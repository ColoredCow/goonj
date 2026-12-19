<?php
// user: ho_account
/**
 * Already sent: skipped, nothing sent.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038904'), ['Contribution_Details.Is_WhatsApp_Message_Send' => TRUE]);
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('skipped', $row['outcome'], 'outcome');
check_same('already_sent', $row['reason'], 'reason');
check_same('WhatsApp receipt already sent', $row['reason_text'], 'reason text');
check_same([], stub_calls_since($off), 'no Glific call');
