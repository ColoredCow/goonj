<?php
// user: ho_account
/**
 * A Completed contribution with no receipt number (imported from Razorpay): failed,
 * nothing sent, and the bulk send doesn't make a receipt number.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038907'), ['source' => 'Imported from Razorpay']);
check_same(NULL, contribution_row($id)['invoice_number'], 'the fixture has no receipt number');
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'outcome');
check_same('no_receipt_number', $row['reason'], 'reason');
check_same('The contribution has no receipt number', $row['reason_text'], 'reason text');
check_same([], stub_calls_since($off), 'no Glific call');
check_same(NULL, contribution_row($id)['invoice_number'], 'still no receipt number');
