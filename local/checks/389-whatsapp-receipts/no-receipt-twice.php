<?php
// user: ho_account
/**
 * No receipt goes twice: (a) two sends in a row, (b) two sends at once from two
 * requests, (d) once "Is WhatsApp Message Send" is cleared, it sends again.
 * The stand-in waits 3 s on numbers ending 98, so the sends overlap.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$donor = fixture_donor('9000038998');
$count = fn(int $off) => count(stub_graphql_calls_since($off, 'createAndSendMessage'));

// (a) Two in a row.
$id = fixture_contribution($donor);
$off = stub_offset();
check_same('sent', ReceiptSender::send($id, ReceiptSender::BULK)['reason'], '(a) first: sent');
check_same('already_sent', ReceiptSender::send($id, ReceiptSender::BULK)['reason'], '(a) second: already sent');
check_same(1, $count($off), '(a) one message');

// (b) Two at once: another request starts while this one waits on Glific.
$id = fixture_contribution($donor);
$off = stub_offset();
$other = check_process_start("echo json_encode(\\Civi\\WhatsAppReceipt\\ReceiptSender::send($id, 'bulk'));");
$here = ReceiptSender::send($id, ReceiptSender::BULK);
$there = json_decode(check_process_result($other), TRUE);
$reasons = [$here['reason'], $there['reason'] ?? 'no answer'];
sort($reasons);
check_same(['already_sent', 'sent'], $reasons, '(b) one sent, the other already sent');
check_same(1, $count($off), '(b) one message');

// (d) Cleared on purpose: sends again.
\Civi\Api4\Contribution::update(FALSE)->addValue('Contribution_Details.Is_WhatsApp_Message_Send', FALSE)->addWhere('id', '=', $id)->execute();
$off = stub_offset();
check_same('sent', ReceiptSender::send($id, ReceiptSender::BULK)['reason'], '(d) sent again');
check_same(1, $count($off), '(d) one message');
