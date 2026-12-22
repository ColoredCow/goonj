<?php
// user: ho_account
/**
 * Glific doesn't accept the message: failed with Glific's reason, not ticked, and
 * the next contribution still goes.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$refused = fixture_contribution(fixture_donor('9000038999'));
$next = fixture_contribution(fixture_donor('9000038906'));
$off = stub_offset();
$row = ReceiptSender::send($refused, ReceiptSender::BULK);
check_same('failed', $row['outcome'], 'refused: outcome');
check_same('glific_rejected', $row['reason'], 'refused: reason');
check_same('WhatsApp (Glific) did not accept the message: Message refused (stand-in)', $row['reason_text'], 'refused: reason text');
check_same('Message refused (stand-in)', $row['detail'], 'refused: Glific\'s message kept as the detail');
check_same(FALSE, contribution_row($refused)['Contribution_Details.Is_WhatsApp_Message_Send'], 'refused: not ticked');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $refused glific_rejected"), 'refused: in CiviCRM\'s log');
$row = ReceiptSender::send($next, ReceiptSender::BULK);
check_same('sent', $row['outcome'], 'next: sent');
check_same(TRUE, contribution_row($next)['Contribution_Details.Is_WhatsApp_Message_Send'], 'next: ticked');
