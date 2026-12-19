<?php
// user: ho_account
/**
 * Glific's answer to the final send doesn't come back clearly (an HTTP 500, a
 * timeout, a dropped connection), so the message may still have gone. The
 * receipt is failed, with a reason that says to check before sending it again.
 * It isn't ticked, and nothing retries it.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038197'));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'outcome');
check_same('unconfirmed', $row['reason'], 'reason');
check(str_contains((string) $row['detail'], '500'), 'the error is kept as the detail, got ' . check_export($row['detail']));
check_same("The send to Glific broke off before Glific confirmed it ({$row['detail']}). It may still have reached the donor, so check before you send it again", $row['reason_text'], 'reason text');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'sent once, not retried');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id unconfirmed: The send to Glific broke off"), 'the failure is in CiviCRM\'s log');

// In a run's summary.
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'completed')
  ->addValue('metadata', BulkRun::newMetadata([$id]))
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
BulkRun::addRow($jobId, $row);
check_same(['unconfirmed'], array_values(BulkRun::results($jobId)), 'the run keeps the result');
$summaryText = BulkRun::summary($jobId)['rows'][0]['reason_text'];
check(str_starts_with($summaryText, 'The send to Glific broke off before Glific confirmed it (Glific gave no clear answer: '), 'the run\'s summary gives the reason, with the error (cut short to keep the run small), got ' . check_export($summaryText));
check(str_ends_with($summaryText, '). It may still have reached the donor, so check before you send it again'), 'the run\'s summary says to check first, got ' . check_export($summaryText));

// In the single send's pop-up.
$donor = fixture_donor('9000038297');
CRM_Core_Session::singleton()->getStatus(TRUE);
$single = fixture_contribution($donor, [], TRUE);
$statuses = array_values(array_filter(CRM_Core_Session::singleton()->getStatus(TRUE) ?: [], fn($s) => ($s['title'] ?? '') === 'WhatsApp receipt may have been sent'));
check_same(1, count($statuses), 'single send: one "WhatsApp receipt may have been sent" message');
check(str_starts_with($statuses[0]['text'], 'The send of receipt ' . contribution_row($single)['invoice_number'] . ' to Glific broke off before Glific confirmed it ('), 'single send: the message says so, got ' . check_export($statuses[0]['text'] ?? NULL));
check(str_ends_with($statuses[0]['text'], '), so it may still have reached the donor. Check before you save this contribution again, because saving sends it again. If it reached them, set Is WhatsApp Message Send to Yes.'), 'single send: the message says what to do, got ' . check_export($statuses[0]['text'] ?? NULL));
check_same(FALSE, contribution_row($single)['Contribution_Details.Is_WhatsApp_Message_Send'], 'single send: not ticked');
