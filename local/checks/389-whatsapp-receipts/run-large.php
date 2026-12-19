<?php
// user: admin
/**
 * A run of 500 where every receipt fails with a long reason: every contribution
 * keeps its result, the job's metadata still fits its column, and the summary
 * says some reasons are cut short.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

$ids = range(1, 500);
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'in_progress')
  ->addValue('metadata', BulkRun::newMetadata($ids))
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
foreach ($ids as $id) {
  BulkRun::addRow($jobId, ['id' => $id, 'reason' => 'glific_rejected', 'detail' => str_repeat('Glific said no. ', 19)]);
}
check_same(array_fill_keys($ids, 'glific_rejected'), BulkRun::results($jobId), 'every contribution has its result');
$bytes = (int) CRM_Core_DAO::singleValueQuery('SELECT LENGTH(metadata) FROM civicrm_user_job WHERE id = %1', [1 => [$jobId, 'Integer']]);
check($bytes < 65535, "the metadata fits its column ($bytes bytes)");
$meta = \Civi\Api4\UserJob::get(FALSE)->addWhere('id', '=', $jobId)->execute()->single()['metadata']['whatsapp_receipt'];
check_same(TRUE, $meta['details_cut'], 'details_cut');

// The largest selection one run can keep is refused before anything is made.
$before = whatsapp_run_count();
$refused = FALSE;
try {
  BulkRun::start(range(1000000, 1000000 + BulkRun::maxContributions([1000000])));
}
catch (CRM_Core_Exception $e) {
  $refused = str_contains($e->getMessage(), 'at most');
}
check($refused, 'a selection too large for one run is refused');
check_same($before, whatsapp_run_count(), 'no run made for it');
