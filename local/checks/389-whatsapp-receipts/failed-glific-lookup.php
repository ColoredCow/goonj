<?php
// user: ho_account
/**
 * Glific doesn't answer the contact lookup: the receipt fails as Glific's failure,
 * to try again later, and stops there. No contact is created, so a contact Glific
 * already has isn't reported as a wrong phone number, and nothing is sent.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038994'));
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);

check_same('failed', $row['outcome'], 'outcome');
check_same('glific_rejected', $row['reason'], 'reason: Glific\'s failure, not the phone number');
check(str_starts_with((string) $row['detail'], 'Glific gave no clear answer'), 'the detail says Glific gave no clear answer, got ' . check_export($row['detail']));
check_same([], stub_graphql_calls_since($off, 'createContact'), 'no contact created');
check_same([], stub_graphql_calls_since($off, 'createAndSendMessage'), 'nothing sent');
check_same(FALSE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
