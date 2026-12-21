<?php

namespace Civi\WhatsAppReceipt;

use Civi\Api4\UserJob;
use Civi\UserJob\UserJobInterface;

/**
 * A bulk send of WhatsApp receipts, run in the background.
 *
 * A run is a UserJob of type JOB_TYPE with its own SQL queue, one item per
 * contribution. Coworker, on the worker server, runs the items one at a time;
 * each goes through ReceiptSender, which re-checks the contribution, so a run
 * never sends a receipt twice. When the queue empties CiviCRM marks the job
 * completed and keeps it for a week (CRM_Core_BAO_UserJob).
 *
 * The results are kept in the job's metadata, under 'whatsapp_receipt':
 * - ids: the selected contributions, in selection order;
 * - results: one letter per id, at the same position (LETTERS; PENDING until
 *   its item has run);
 * - details: Glific's words or the CRM's error, by contribution id, cut to
 *   DETAIL_LENGTH characters;
 * - details_cut: TRUE once the details were dropped to keep the metadata
 *   under MAX_METADATA_BYTES (its column holds 65,535). Every reason is also
 *   in the CRM's log.
 * One letter per contribution keeps a run of several thousand in the column;
 * a selection that wouldn't fit is refused before anything is made.
 */
class BulkRun implements UserJobInterface {

  const JOB_TYPE = 'whatsapp_receipt';

  const QUEUE_PREFIX = 'whatsapp_receipt_';

  const MAX_METADATA_BYTES = 60000;

  const DETAIL_LENGTH = 150;

  /**
   * How long an item is reserved for its worker: longer than one receipt can
   * take at worst, so no other worker takes it while it is still being sent.
   * At worst: the contribution's lock wait (ReceiptSender::LOCK_TIMEOUT, 60 s),
   * ten Glific calls at their limit (GlificClient::CONNECT_TIMEOUT + TIMEOUT,
   * 40 s each: renewal and login, five for a new contact's message, then a
   * renewal, login and retry after a 401) and up to a minute for the PDF:
   * 520 s. An item whose worker stopped holds up the rest of the run this long
   * at most; it is then dropped and shows as not reached.
   */
  const LEASE_SECONDS = 600;

  const PENDING = '-';

  /**
   * Each result's letter in 'results', in the order a summary lists them.
   */
  const LETTERS = [
    Result::SENT => 's',
    Result::NOT_RECORDED => 'u',
    Result::NO_PHONE => 'p',
    Result::INVALID_PHONE => 'i',
    Result::GLIFIC_REJECTED => 'g',
    Result::UNCONFIRMED => 'q',
    Result::NO_RECEIPT_NUMBER => 'r',
    Result::BUSY => 'b',
    Result::ERROR => 'x',
    Result::NOT_REACHED => 'n',
    Result::NOT_COMPLETED => 'c',
    Result::ALREADY_SENT => 'a',
    Result::HAS_EMAIL => 'e',
  ];

  /**
   *
   */
  public static function getUserJobInfo(): array {
    return [
      [
        'id' => self::JOB_TYPE,
        'name' => self::JOB_TYPE,
        'label' => \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipts'),
        'entity' => 'Contribution',
        'url' => 'civicrm/whatsapp-receipts/run',
      ],
    ];
  }

  /**
   * Not used: the queue holds one task per contribution (runItem).
   */
  public static function runJob(\CRM_Queue_TaskContext $taskContext, int $userJobID, int $limit, int $offset): bool {
    return TRUE;
  }

  /**
   * Starts a run over these contributions: the job, its queue, one item each.
   *
   * Sends nothing: coworker runs the queue.
   *
   * @return array
   *   user_job_id, and url: the run's page, absolute and not HTML-escaped.
   */
  public static function start(array $contributionIds): array {
    $ids = array_values(array_unique(array_filter(array_map('intval', $contributionIds))));
    if (!$ids) {
      throw new \CRM_Core_Exception(\CRM_Civiglific_ExtensionUtil::ts('No contributions selected.'));
    }
    self::refuseIfTooMany($ids);
    $tx = new \CRM_Core_Transaction();
    try {
      $jobId = (int) UserJob::create(FALSE)
        ->addValue('job_type', self::JOB_TYPE)
        ->addValue('status_id:name', 'scheduled')
        ->addValue('metadata', self::newMetadata($ids))
        ->execute()->single()['id'];
      $queue = \Civi::queue(self::QUEUE_PREFIX . $jobId, [
        'type' => 'Sql',
        'runner' => 'task',
        'error' => 'delete',
        'retry_limit' => 0,
        'lease_time' => self::LEASE_SECONDS,
      ]);
      UserJob::update(FALSE)
        ->addWhere('id', '=', $jobId)
        ->addValue('queue_id.name', $queue->getName())
        ->execute();
      foreach ($ids as $id) {
        $queue->createItem(new \CRM_Queue_Task([self::class, 'runItem'], [$jobId, $id], 'Contribution ' . $id));
      }
      (new \CRM_Queue_Runner(['queue' => $queue, 'title' => \CRM_Civiglific_ExtensionUtil::ts('Send receipts on WhatsApp')]))->startBackgroundRun();
    }
    catch (\Throwable $e) {
      $tx->rollback();
      throw $e;
    }
    $tx->commit();
    return [
      'user_job_id' => $jobId,
      'url' => \CRM_Utils_System::url('civicrm/whatsapp-receipts/run', ['id' => $jobId], TRUE, NULL, FALSE),
    ];
  }

  /**
   * Refuses a selection too large for one run, with a message staff can act on.
   *
   * @throws \CRM_Core_Exception
   */
  public static function refuseIfTooMany(array $ids): void {
    $max = self::maxContributions($ids);
    if (count($ids) > $max) {
      // Marked to show: CiviCRM otherwise shows staff without "view debug output" only "Sorry an error occurred".
      throw new \CRM_Core_Exception(\CRM_Civiglific_ExtensionUtil::ts('Too many contributions for one run: %1 selected. Select at most %2 at a time, and send the rest in another run.', [1 => count($ids), 2 => $max]), 0, ['show_detailed_error' => TRUE]);
    }
  }

  /**
   * The most contributions one run can keep results for, for ids like these.
   */
  public static function maxContributions(array $ids): int {
    $digits = max(1, (int) ceil(array_sum(array_map(fn($id) => strlen((string) $id), $ids)) / max(1, count($ids))));
    $fixed = strlen(json_encode(['whatsapp_receipt' => self::newMetadata([])['whatsapp_receipt']]));
    // Each id costs its digits and a comma in 'ids', and one letter in 'results'.
    return intdiv(self::MAX_METADATA_BYTES - $fixed, $digits + 2);
  }

  /**
   * A new run's metadata.
   */
  public static function newMetadata(array $ids): array {
    $ids = array_values(array_map('intval', $ids));
    return [
      'whatsapp_receipt' => [
        'ids' => $ids,
        'results' => str_repeat(self::PENDING, count($ids)),
        'details' => [],
        'details_cut' => FALSE,
      ],
    ];
  }

  /**
   * One queue item: sends one receipt and records its result.
   *
   * Runs on the worker server, with no one signed in. A receipt that isn't sent
   * is a result, not a queue error, so this returns TRUE.
   */
  public static function runItem(\CRM_Queue_TaskContext $ctx, int $userJobId, int $contributionId): bool {
    $row = ReceiptSender::send($contributionId, ReceiptSender::BULK);
    self::addRow($userJobId, $row);
    return TRUE;
  }

  /**
   * Records one contribution's result in the run.
   *
   * A result for a contribution that has one replaces it, except that 'sent'
   * is never replaced: an item run twice stays one result, and stays sent.
   */
  public static function addRow(int $userJobId, array $row): void {
    $lock = \Civi::lockManager()->acquire('data.civiglific.whatsapp_receipt_run.' . $userJobId, 30);
    if (!$lock->isAcquired()) {
      throw new \CRM_Core_Exception("WhatsApp receipt run $userJobId is busy: result for contribution {$row['id']} not recorded");
    }
    try {
      $metadata = UserJob::get(FALSE)->addSelect('metadata')->addWhere('id', '=', $userJobId)->execute()->single()['metadata'];
      $run = &$metadata['whatsapp_receipt'];
      $id = (int) $row['id'];
      $position = array_search($id, $run['ids'], TRUE);
      if ($position === FALSE) {
        return;
      }
      if ($run['results'][$position] === self::LETTERS[Result::SENT]) {
        return;
      }
      $run['results'][$position] = self::LETTERS[$row['reason']] ?? self::LETTERS[Result::ERROR];
      unset($run['details'][$id]);
      $detail = (string) ($row['detail'] ?? '');
      if (in_array($row['reason'], [Result::GLIFIC_REJECTED, Result::INVALID_PHONE, Result::UNCONFIRMED, Result::ERROR], TRUE) && $detail !== '' && !$run['details_cut']) {
        $run['details'][$id] = mb_substr($detail, 0, self::DETAIL_LENGTH);
      }
      if (strlen(json_encode($metadata)) > self::MAX_METADATA_BYTES) {
        $run['details'] = [];
        $run['details_cut'] = TRUE;
      }
      UserJob::update(FALSE)->addWhere('id', '=', $userJobId)->addValue('metadata', $metadata)->execute();
    }
    finally {
      $lock->release();
    }
  }

  /**
   * Each contribution's result so far, by contribution id, in selection order.
   *
   * @return string[]
   *   Result codes; contributions whose item hasn't run are left out.
   */
  public static function results(int $userJobId): array {
    $job = self::job($userJobId);
    return $job ? self::codes($job['metadata']['whatsapp_receipt'], FALSE) : [];
  }

  /**
   * What the run's page shows.
   *
   * @return array|null
   *   NULL when there is no such run, or it is no longer kept.
   */
  public static function summary(int $userJobId): ?array {
    $job = self::job($userJobId);
    if (!$job) {
      return NULL;
    }
    $run = $job['metadata']['whatsapp_receipt'];
    $finished = self::isFinished($job);
    $codes = self::codes($run, $finished);
    $order = array_flip(array_keys(self::LETTERS));
    $position = array_flip($run['ids']);
    $listed = array_filter($codes, fn($code) => $code !== Result::SENT);
    uksort($listed, function ($a, $b) use ($listed, $order, $position) {
      return [$order[$listed[$a]], $position[$a]] <=> [$order[$listed[$b]], $position[$b]];
    });
    $contributions = $listed ? ReceiptRules::load(array_keys($listed)) : [];
    $rows = [];
    foreach ($listed as $id => $code) {
      $detail = $run['details'][$id] ?? NULL;
      if ($detail === NULL && in_array($code, [Result::GLIFIC_REJECTED, Result::ERROR], TRUE)) {
        $detail = \CRM_Civiglific_ExtensionUtil::ts("see the CRM's log");
      }
      $contribution = $contributions[$id] ?? [];
      $rows[] = [
        'id' => $id,
        'outcome' => Result::outcome($code),
        'reason' => $code,
        'reason_text' => Result::text($code, $detail),
        'contact_id' => $contribution['contact_id'] ?? NULL,
        'invoice_number' => $contribution['invoice_number'] ?? NULL,
        'display_name' => $contribution['display_name'] ?? NULL,
        'phone' => $contribution['phone'] ?? NULL,
        'total_amount' => $contribution['total_amount'] ?? NULL,
        'currency' => $contribution['currency'] ?? NULL,
      ];
    }
    return [
      'id' => $userJobId,
      'finished' => $finished,
      'total' => count($run['ids']),
      'done' => count($codes),
      'counts' => self::counts($codes),
      'rows' => $rows,
      'details_cut' => (bool) $run['details_cut'],
      'started' => $job['created_date'],
      'started_by' => $job['created_id.display_name'],
      'started_by_id' => $job['created_id'],
      'ended' => $job['end_date'],
    ];
  }

  /**
   * The runs still kept, newest first.
   */
  public static function recentRuns(): array {
    $jobs = UserJob::get(FALSE)
      ->addSelect('id', 'created_date', 'created_id', 'created_id.display_name', 'end_date', 'expires_date', 'status_id:name', 'metadata')
      ->addWhere('job_type', '=', self::JOB_TYPE)
      ->addClause('OR', ['expires_date', 'IS NULL'], ['expires_date', '>', 'now'])
      ->addOrderBy('created_date', 'DESC')
      ->addOrderBy('id', 'DESC')
      ->execute();
    $runs = [];
    foreach ($jobs as $job) {
      if (!isset($job['metadata']['whatsapp_receipt'])) {
        continue;
      }
      $finished = self::isFinished($job);
      $runs[] = [
        'id' => $job['id'],
        'started' => $job['created_date'],
        'started_by' => $job['created_id.display_name'],
        'started_by_id' => $job['created_id'],
        'total' => count($job['metadata']['whatsapp_receipt']['ids']),
        'counts' => self::counts(self::codes($job['metadata']['whatsapp_receipt'], $finished)),
        'finished' => $finished,
      ];
    }
    return $runs;
  }

  /**
   * The job, if it is a run and still kept.
   */
  private static function job(int $userJobId): ?array {
    $job = UserJob::get(FALSE)
      ->addSelect('id', 'created_date', 'created_id', 'created_id.display_name', 'end_date', 'expires_date', 'status_id:name', 'metadata')
      ->addWhere('id', '=', $userJobId)
      ->addWhere('job_type', '=', self::JOB_TYPE)
      ->execute()->first();
    if (!$job || !isset($job['metadata']['whatsapp_receipt'])) {
      return NULL;
    }
    if ($job['expires_date'] && strtotime($job['expires_date']) < time()) {
      return NULL;
    }
    return $job;
  }

  /**
   *
   */
  private static function isFinished(array $job): bool {
    return !in_array($job['status_id:name'], ['draft', 'scheduled', 'in_progress'], TRUE);
  }

  /**
   * Result codes by contribution id. Once the run is finished, a contribution
   * with none was never reached.
   */
  private static function codes(array $run, bool $finished): array {
    $codeOf = array_flip(self::LETTERS);
    $codes = [];
    foreach ($run['ids'] as $position => $id) {
      $letter = $run['results'][$position] ?? self::PENDING;
      if ($letter === self::PENDING) {
        if ($finished) {
          $codes[$id] = Result::NOT_REACHED;
        }
        continue;
      }
      $codes[$id] = $codeOf[$letter] ?? Result::ERROR;
    }
    return $codes;
  }

  /**
   *
   */
  private static function counts(array $codes): array {
    $counts = ['sent' => 0, 'skipped' => 0, 'failed' => 0];
    foreach ($codes as $code) {
      $counts[Result::outcome($code)]++;
    }
    return $counts;
  }

}
