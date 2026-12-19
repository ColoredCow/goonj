<?php
// user: ho_account
/**
 * A run cut short while a receipt was being sent: once the run is finished, that
 * contribution is failed, and its reason says the receipt may already have
 * reached the donor, so staff check before sending it again.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

[$sent, $cutShort] = [990000001, 990000002];
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'in_progress')
  ->addValue('metadata', BulkRun::newMetadata([$sent, $cutShort]))
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
BulkRun::addRow($jobId, ['id' => $sent, 'reason' => 'sent']);
// The worker stopped while sending the second: its result was never written.
\Civi\Api4\UserJob::update(FALSE)->addWhere('id', '=', $jobId)->addValue('status_id:name', 'completed')->execute();

$summary = BulkRun::summary($jobId);
check_same(['sent' => 1, 'skipped' => 0, 'failed' => 1], $summary['counts'], 'the counts');
check_same([$cutShort, 'failed', 'not_reached'], [$summary['rows'][0]['id'], $summary['rows'][0]['outcome'], $summary['rows'][0]['reason']], 'the cut-short contribution');
check_same(
  'The CRM stopped before it could record this receipt as sent. It may still have reached the donor, so check before you send it again',
  $summary['rows'][0]['reason_text'],
  'its reason'
);
