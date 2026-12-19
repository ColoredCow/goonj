<?php
// user: ho_account
/**
 * A number WhatsApp rejects as invalid: failed, not ticked. The reason gives
 * Glific's own words, in the run's summary and the single send's pop-up alike;
 * when Glific gave none, the CRM's own.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;
use Civi\WhatsAppReceipt\ReceiptSender;
use Civi\WhatsAppReceipt\Result;

$glific = 'Phone has invalid format (stand-in)';
$words = "WhatsApp (Glific) did not accept the phone number: $glific";

$id = fixture_contribution(fixture_donor('900000012'));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'outcome');
check_same('invalid_phone', $row['reason'], 'reason');
check_same($glific, $row['detail'], 'Glific\'s words kept as the detail');
check_same($words, $row['reason_text'], 'reason text');
check_same(0, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'no message');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id invalid_phone: $words"), 'the failure is in CiviCRM\'s log, with Glific\'s words');
check_same('Phone number rejected by WhatsApp as invalid', Result::text(Result::INVALID_PHONE), 'without Glific\'s words: the CRM\'s own');

// In a run's summary.
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'completed')
  ->addValue('metadata', BulkRun::newMetadata([$id]))
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
BulkRun::addRow($jobId, $row);
check_same($words, BulkRun::summary($jobId)['rows'][0]['reason_text'], 'the run\'s summary gives Glific\'s words');

// In the single send's pop-up.
$donor = fixture_donor('900000014');
CRM_Core_Session::singleton()->getStatus(TRUE);
$single = fixture_contribution($donor, [], TRUE);
$name = \Civi\Api4\Contact::get(FALSE)->addSelect('display_name')->addWhere('id', '=', $donor)->execute()->first()['display_name'];
$statuses = array_values(array_filter(CRM_Core_Session::singleton()->getStatus(TRUE) ?: [], fn($s) => ($s['title'] ?? '') === 'WhatsApp receipt not sent'));
check_same(1, count($statuses), 'single send: one "WhatsApp receipt not sent" message');
check_same(
  "The receipt " . contribution_row($single)['invoice_number'] . " wasn't sent on WhatsApp: $words. Correct the phone number of $name, then save this contribution again to send it.",
  $statuses[0]['text'],
  'single send: the message, word for word'
);
