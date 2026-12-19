<?php
// user: ho_account
/**
 * Glific accepts the message, but the CRM can't tick it sent. The tick is tried
 * a second time; if that works, the receipt is sent as usual. If it fails again,
 * the receipt is never reported as not sent: it is failed as "not recorded", and
 * the words say it went and must not be sent again. The run, the log and the
 * single send's pop-up all say so.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;
use Civi\WhatsAppReceipt\ReceiptSender;

/**
 * Makes the next $times writes of "Is WhatsApp Message Send" fail, as a database
 * error would.
 */
function fail_tick_writes(int $times): void {
  static $left = 0;
  static $listening = FALSE;
  $left = $times;
  if ($listening) {
    return;
  }
  $listening = TRUE;
  \Civi::dispatcher()->addListener('civi.api.prepare', function ($event) use (&$left) {
    $request = $event->getApiRequest();
    if ($left > 0 && $request instanceof \Civi\Api4\Generic\AbstractUpdateAction && $request->getEntityName() === 'Contribution'
      && array_key_exists('Contribution_Details.Is_WhatsApp_Message_Send', $request->getValues())) {
      $left--;
      throw new \CRM_Core_Exception('Simulated database failure (check)');
    }
  }, 1000);
}

$words = "Sent on WhatsApp, but the CRM could not record it as sent. Don't send it again: set Is WhatsApp Message Send to Yes on this contribution";

// The first write fails, the second works.
$id = fixture_contribution(fixture_donor('9000038931'));
fail_tick_writes(1);
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('sent', $row['reason'], 'one failed write: sent');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'one failed write: one message');
check_same(TRUE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'one failed write: ticked on the second try');

// Both writes fail, in a run.
$id = fixture_contribution(fixture_donor('9000038932'));
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'in_progress')
  ->addValue('metadata', BulkRun::newMetadata([$id]))
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
fail_tick_writes(2);
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
BulkRun::addRow($jobId, $row);
check_same(['failed', 'not_recorded'], [$row['outcome'], $row['reason']], 'two failed writes: outcome and reason');
check_same($words, $row['reason_text'], 'two failed writes: the words');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'two failed writes: one message');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'two failed writes: not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id not_recorded"), 'two failed writes: in CiviCRM\'s log');
check(civicrm_log_contains('Simulated database failure (check)'), 'two failed writes: the database\'s error is in CiviCRM\'s log');
\Civi\Api4\UserJob::update(FALSE)->addWhere('id', '=', $jobId)->addValue('status_id:name', 'completed')->execute();
$summary = BulkRun::summary($jobId);
check_same(['sent' => 0, 'skipped' => 0, 'failed' => 1], $summary['counts'], 'the run\'s counts');
check_same([$id, 'not_recorded', $words], [$summary['rows'][0]['id'], $summary['rows'][0]['reason'], $summary['rows'][0]['reason_text']], 'the run lists it, with the words');

// Both writes fail, in the single send from the contribution form.
fail_tick_writes(2);
CRM_Core_Session::singleton()->getStatus(TRUE);
$off = stub_offset();
$id = fixture_contribution(fixture_donor('9000038933'), [], TRUE);
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'single send: one message');
$values = contribution_row($id);
check_same(FALSE, $values['Contribution_Details.Is_WhatsApp_Message_Send'], 'single send: not ticked');
$statuses = array_values(array_filter(CRM_Core_Session::singleton()->getStatus(TRUE) ?: [], fn($s) => ($s['title'] ?? '') === 'WhatsApp receipt sent, not recorded'));
check_same(1, count($statuses), 'single send: one "WhatsApp receipt sent, not recorded" message');
check_same('error', $statuses[0]['type'], 'single send: shown as an error, which stays until closed');
check_same("The receipt {$values['invoice_number']} was sent on WhatsApp, but the CRM could not record it as sent. Don't send it again: set Is WhatsApp Message Send to Yes on this contribution.", $statuses[0]['text'], 'single send: the message, word for word');
