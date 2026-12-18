<?php
// user: ho_account
/**
 * A number WhatsApp rejects as invalid: failed, not ticked.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('900000012'));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'outcome');
check_same('invalid_phone', $row['reason'], 'reason');
check_same('Phone number rejected by WhatsApp as invalid', $row['reason_text'], 'reason text');
check_same(0, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'no message');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id invalid_phone"), 'the failure is in CiviCRM\'s log');
