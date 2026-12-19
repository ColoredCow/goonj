<?php
// user: ho_account
/**
 * A bulk send runs in the background: starting it queues one item per contribution
 * and sends nothing; running the queue sends, and the run's summary says what was
 * sent, skipped and failed. CiviCRM marks the run completed and keeps it a week.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

$ids = [
  fixture_contribution(fixture_donor('9000038914')),
  fixture_contribution(fixture_donor('9000038923', TRUE)),
  fixture_contribution(fixture_donor(NULL)),
];
$off = stub_offset();
$start = \Civi\Api4\WhatsAppReceipt::start()->setContributionIds($ids)->execute()->single();
$jobId = $start['user_job_id'];
fixture_run_cleanup($jobId);
check_same(CRM_Utils_System::url('civicrm/whatsapp-receipts/run', ['id' => $jobId], TRUE, NULL, FALSE), $start['url'], 'the run page\'s address');
$job = \Civi\Api4\UserJob::get(FALSE)->addSelect('job_type', 'status_id:name', 'created_id')->addWhere('id', '=', $jobId)->execute()->single();
check_same('whatsapp_receipt', $job['job_type'], 'job type');
check_same('scheduled', $job['status_id:name'], 'job status');
check_same((int) CRM_Core_Session::getLoggedInContactID(), (int) $job['created_id'], 'started by the signed-in person');
$queue = \Civi\Api4\Queue::get(FALSE)->addWhere('name', '=', "whatsapp_receipt_$jobId")->execute()->single();
check_same('active', $queue['status'], 'queue status');
check_same(3, \Civi::queue("whatsapp_receipt_$jobId")->numberOfItems(), 'queue items');
check_same([], stub_calls_since($off), 'no Glific call yet');
$waiting = BulkRun::summary($jobId);
check_same([FALSE, 3, 0], [$waiting['finished'], $waiting['total'], $waiting['done']], 'summary before the run: not finished, 0 of 3');

\Civi\Api4\Queue::run(FALSE)->setQueue("whatsapp_receipt_$jobId")->setMaxRequests(-1)->execute();

$sends = stub_graphql_calls_since($off, 'createAndSendMessage');
check_same(1, count($sends), 'one message');
check(str_contains(json_encode($sends), '9000038914'), 'the message is for the donor with a phone and no email');
$summary = BulkRun::summary($jobId);
check_same(TRUE, $summary['finished'], 'finished');
check_same(3, $summary['total'], 'total');
check_same(3, $summary['done'], 'done');
check_same(['sent' => 1, 'skipped' => 1, 'failed' => 1], $summary['counts'], 'counts');
check_same(['no_phone', 'has_email'], array_column($summary['rows'], 'reason'), 'rows: failed first, then skipped');
check_same($ids[2], $summary['rows'][0]['id'], 'the failed row is the donor with no phone');
$job = \Civi\Api4\UserJob::get(FALSE)->addSelect('status_id:name', 'expires_date')->addWhere('id', '=', $jobId)->execute()->single();
check_same('completed', $job['status_id:name'], 'job completed');
$days = (strtotime($job['expires_date']) - time()) / 86400;
check($days > 6 && $days < 8, "kept for a week (expires in $days days)");
check(CRM_Core_Permission::checkMenuItem(CRM_Core_Menu::get('civicrm/whatsapp-receipts/run')), 'the run page opens for this role');
check(in_array($jobId, array_column(BulkRun::recentRuns(), 'id'), TRUE), 'the run is in the week\'s runs');
check_same('civicrm/whatsapp-receipts/run', CRM_Core_Menu::get('civicrm/whatsapp-receipts/run')['path'] ?? NULL, 'the run page\'s route exists');
