<?php

namespace Civi\WhatsAppReceipt;

use Civi\Api4\CustomField;
use Civi\CollectionCampService;
use Civi\Api4\Contribution;
use Civi\WhatsApp\SendResult;
use Civi\WhatsApp\WhatsAppSender;
use CRM\Civiglific\GlificClient;

/**
 * Sends one contribution's receipt on WhatsApp, for the single send from the
 * contribution form and for the bulk send alike.
 *
 * It takes a lock on the contribution, checks it again, makes the PDF, sends it,
 * and ticks "Is WhatsApp Message Send" only when Glific accepts the message (or
 * test mode holds it back). If the tick can't be written, the result says the
 * receipt went but isn't recorded, never that it wasn't sent. A failure is logged. Nothing else is changed: not
 * "Send Receipt via WhatsApp", and no activity is added.
 */
class ReceiptSender {

  /**
   * The bulk send: the bulk rules (ReceiptRules::evaluate).
   */
  const BULK = 'bulk';

  /**
   * The contribution form's send: its own, older rules.
   */
  const SINGLE = 'single';

  /**
   * How long to wait for another send of the same receipt, in seconds.
   */
  const LOCK_TIMEOUT = 60;

  /**
   * The same, when this send runs inside a transaction: a contribution form's
   * save, which already holds the contribution's rows. The other send may need
   * those rows to tick the receipt sent, and the database can't see that each
   * waits for the other; so this one gives up first (busy), well before the
   * database's own row-lock timeout (50 s), and lets the other finish.
   */
  const LOCK_TIMEOUT_IN_TRANSACTION = 5;

  /**
   * Contributions being sent in this request.
   *
   * @var array
   */
  protected static $handling = [];

  /**
   * The table and column of Is WhatsApp Message Send, once looked up.
   *
   * @var array
   */
  protected static $tickColumn;

  /**
   * Whether this request is sending this contribution's receipt right now.
   *
   * Making the PDF and ticking the contribution save it, which runs the
   * contribution form's send hook in the same request; the hook asks this, so
   * that it doesn't send the same receipt again.
   */
  public static function isHandling(int $contributionId): bool {
    return isset(self::$handling[$contributionId]);
  }

  /**
   * Send one contribution's receipt, if the rules allow it.
   *
   * @param int $contributionId
   * @param string $mode
   *   self::BULK or self::SINGLE.
   *
   * @return array
   *   id, contact_id, outcome ('sent', 'skipped' or 'failed'), reason (a Result
   *   code), reason_text, detail (Glific's or the error's message, if any),
   *   invoice_number, display_name, phone, total_amount, currency, dry_run.
   */
  public static function send(int $contributionId, string $mode): array {
    self::$handling[$contributionId] = TRUE;
    $row = ['id' => $contributionId];
    $code = NULL;
    $detail = NULL;
    $dryRun = FALSE;
    $lock = NULL;
    try {
      $timeout = \CRM_Core_Transaction::isActive() ? self::LOCK_TIMEOUT_IN_TRANSACTION : self::LOCK_TIMEOUT;
      $lock = \Civi::lockManager()->acquire('data.civiglific.whatsapp_receipt.' . $contributionId, $timeout);
      if (!$lock->isAcquired()) {
        $code = Result::BUSY;
      }
      else {
        $row = self::load($contributionId);
        if ($mode === self::SINGLE && trim((string) $row['invoice_number']) === '') {
          // The contribution form's send makes a missing receipt number, as it
          // always has. The bulk send never does: that would issue a new
          // statutory receipt number.
          self::generateReceiptNumber($contributionId);
          $row = self::load($contributionId);
        }
        $code = ReceiptRules::evaluate($row, $mode);
        if ($code === NULL) {
          [$code, $detail, $dryRun] = self::sendReceipt($contributionId, $row);
        }
      }
    }
    catch (\Throwable $e) {
      $code = Result::ERROR;
      $detail = $e->getMessage();
      \Civi::log()->error('[WhatsAppReceipt] contribution {id}: {message}', [
        'id' => $contributionId,
        'message' => GlificClient::hideNumbers($e->getMessage()),
        'exception' => $e,
      ]);
    }
    finally {
      self::release($lock);
      unset(self::$handling[$contributionId]);
    }
    // The detail is kept (a run's record, the log): never with a phone number in it.
    $detail = GlificClient::hideNumbers($detail);

    $result = [
      'id' => $contributionId,
      'contact_id' => $row['contact_id'] ?? NULL,
      'outcome' => Result::outcome($code),
      'reason' => $code,
      'reason_text' => Result::text($code, $detail),
      'detail' => $detail,
      'invoice_number' => $row['invoice_number'] ?? NULL,
      'display_name' => $row['display_name'] ?? NULL,
      'phone' => $row['phone'] ?? NULL,
      'total_amount' => $row['total_amount'] ?? NULL,
      'currency' => $row['currency'] ?? NULL,
      'dry_run' => $dryRun,
    ];
    if ($result['outcome'] === 'failed') {
      \Civi::log()->warning("[WhatsAppReceipt] contribution {$contributionId} {$code}: {$result['reason_text']}");
    }
    return $result;
  }

  /**
   * Make the PDF, send it, and tick the contribution if Glific accepted it.
   *
   * @return array
   *   [result code, detail, dry run].
   */
  protected static function sendReceipt(int $contributionId, array $row): array {
    $pdfUrl = ReceiptPdf::make($contributionId, $row);
    $templateId = ($row['page_name'] ?? '') === 'Team_5000' ? CIVICRM_GLIFIC_TEMPLATE_ID_TEAM5000 : CIVICRM_GLIFIC_TEMPLATE_ID_DEFAULT;
    $name = $row['display_name'] ?: 'Valued Supporter';
    $sent = (new WhatsAppSender())->sendDocument($row['phone'], $name, $pdfUrl, (int) $templateId, [
      $name,
      $row['invoice_number'] ?: '-',
    ]);
    if ($sent->sent || $sent->dryRun) {
      $error = self::tick($contributionId);
      if ($error !== NULL) {
        // Glific has the message: never report it as not sent, which would send it again.
        \Civi::log()->error('[WhatsAppReceipt] contribution {id}: sent on WhatsApp (Glific message {message_id}), but not recorded as sent: {message}', [
          'id' => $contributionId,
          'message_id' => $sent->messageId ?? 'none, test mode',
          'message' => $error,
        ]);
        return [Result::NOT_RECORDED, $error, $sent->dryRun];
      }
      return [Result::SENT, NULL, $sent->dryRun];
    }
    $detail = in_array($sent->failure, [SendResult::GLIFIC_REJECTED, SendResult::INVALID_PHONE, SendResult::UNCONFIRMED], TRUE) ? $sent->glificMessage : NULL;
    return [$sent->failure, $detail, FALSE];
  }

  /**
   * Tick "Is WhatsApp Message Send", trying a second time if the first write fails.
   *
   * @return string|null
   *   NULL once ticked; otherwise the last write's error.
   */
  protected static function tick(int $contributionId): ?string {
    $error = NULL;
    for ($try = 1; $try <= 2; $try++) {
      try {
        Contribution::update(FALSE)
          ->addValue('Contribution_Details.Is_WhatsApp_Message_Send', TRUE)
          ->addWhere('id', '=', $contributionId)
          ->execute();
        return NULL;
      }
      catch (\Throwable $e) {
        $error = $e->getMessage();
      }
    }
    return $error;
  }

  /**
   * The contribution's row for the rules, read again from the database.
   */
  protected static function load(int $contributionId): array {
    $row = ReceiptRules::load([$contributionId])[$contributionId] ?? NULL;
    if (!$row) {
      throw new \CRM_Core_Exception("Contribution $contributionId not found");
    }
    // Inside a save's transaction a plain read keeps the view the transaction
    // first had: a tick that a bulk run committed since then, just before it
    // let go of the lock, isn't seen. A locking read gives the latest saved
    // value, so a receipt the run just sent isn't sent again.
    $row['is_sent'] = $row['is_sent'] || self::tickedNow($contributionId);
    return $row;
  }

  /**
   * Whether the contribution is ticked as sent, as last saved by anyone.
   */
  protected static function tickedNow(int $contributionId): bool {
    if (!isset(self::$tickColumn)) {
      $field = CustomField::get(FALSE)
        ->addSelect('column_name', 'custom_group_id.table_name')
        ->addWhere('custom_group_id.name', '=', 'Contribution_Details')
        ->addWhere('name', '=', 'Is_WhatsApp_Message_Send')
        ->execute()->single();
      self::$tickColumn = [$field['custom_group_id.table_name'], $field['column_name']];
    }
    [$table, $column] = self::$tickColumn;
    return (bool) \CRM_Core_DAO::singleValueQuery("SELECT `$column` FROM `$table` WHERE entity_id = %1 LOCK IN SHARE MODE", [1 => [$contributionId, 'Integer']]);
  }

  /**
   * Give the contribution a receipt number, as Goonj's save hook does.
   */
  protected static function generateReceiptNumber(int $contributionId): void {
    try {
      $ref = (object) ['id' => $contributionId];
      CollectionCampService::generateInvoiceNumber('edit', 'Contribution', $contributionId, $ref);
    }
    catch (\Throwable $e) {
      \Civi::log()->error('[WhatsAppReceipt] receipt number for contribution {id}: {message}', [
        'id' => $contributionId,
        'message' => $e->getMessage(),
      ]);
    }
  }

  /**
   * Let the next send of this receipt go ahead.
   *
   * Inside a transaction (the contribution form's save), CiviCRM releases the
   * lock only once the transaction is committed or rolled back: until then the
   * tick isn't visible to another send, which would send again.
   */
  protected static function release($lock): void {
    if ($lock && $lock->isAcquired()) {
      $lock->release();
    }
  }

}
