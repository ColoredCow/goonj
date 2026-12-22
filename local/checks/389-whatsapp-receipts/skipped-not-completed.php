<?php
// user: ho_account
/**
 * Not Completed: skipped, nothing sent, nothing changed.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038903'), ['contribution_status_id:name' => 'Pending']);
$before = contribution_row($id);
sleep(1);
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('skipped', $row['outcome'], 'outcome');
check_same('not_completed', $row['reason'], 'reason');
check_same('Contribution is not Completed', $row['reason_text'], 'reason text');
check_same([], stub_calls_since($off), 'no Glific call');
check_same($before, contribution_row($id), 'the contribution is unchanged');
