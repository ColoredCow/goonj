<?php
// user: ho_account
/**
 * No phone number: failed, not ticked, and the failure is in CiviCRM's log.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor(NULL));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'outcome');
check_same('no_phone', $row['reason'], 'reason');
check_same('No phone number on the contact', $row['reason_text'], 'reason text');
check_same([], stub_calls_since($off), 'no Glific call');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id no_phone"), 'the failure is in CiviCRM\'s log');
