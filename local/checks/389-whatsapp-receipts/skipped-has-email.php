<?php
// user: ho_account
/**
 * The donor has an email address: skipped, nothing sent.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038905', TRUE));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('skipped', $row['outcome'], 'outcome');
check_same('has_email', $row['reason'], 'reason');
check_same('Contact has an email address (the receipt goes by email instead)', $row['reason_text'], 'reason text');
check_same([], stub_calls_since($off), 'no Glific call');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
