<?php
// user: ho_account
/**
 * A contribution still ticked "Send Receipt via WhatsApp" after a failed single send,
 * then sent in bulk: making its PDF saves the receipt date, which runs the
 * single-send hook in the same request. Still one message.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$donor = fixture_donor(NULL);
$id = fixture_contribution($donor, [], TRUE);
// As after a failed single send: still asking to be sent, not ticked sent, and no
// PDF made yet, so no receipt date.
CRM_Core_DAO::executeQuery('UPDATE civicrm_contribution SET receipt_date = NULL WHERE id = %1', [1 => [$id, 'Integer']]);
\Civi\Api4\Contribution::update(FALSE)->addValue('Contribution_Details.Is_WhatsApp_Message_Send', FALSE)->addWhere('id', '=', $id)->execute();
check_same('Send_Receipt_via_WhatsApp', \Civi\Api4\Contribution::get(FALSE)->addSelect('Contribution_Details.Send_Receipt_via_WhatsApp:name')->addWhere('id', '=', $id)->execute()->first()['Contribution_Details.Send_Receipt_via_WhatsApp:name'], 'still asking to be sent');
fixture_add_phone($donor, '9000038908');

// The bulk send in a request of its own, as on the worker.
$off = stub_offset();
$out = check_process_result(check_process_start("echo json_encode(\\Civi\\WhatsAppReceipt\\ReceiptSender::send($id, 'bulk'));"));
$row = json_decode($out, TRUE);
check_same('sent', $row['outcome'] ?? $out, 'outcome');
$messages = array_filter(stub_graphql_calls_since($off, 'createAndSendMessage'), fn($c) => $c['body']['variables']['input']['receiverId'] === '919000038908');
check_same(1, count($messages), 'one message for 919000038908');
