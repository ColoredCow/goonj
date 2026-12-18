<?php
// user: ho_account
/**
 * A Team 5000 donation gets the Team 5000 template.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038902'), ['contribution_page_id:name' => 'Team_5000']);
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);
check_same('sent', $row['outcome'], 'outcome');
$messages = stub_graphql_calls_since($off, 'createAndSendMessage');
check_same(1, count($messages), 'one message');
check_same((int) CIVICRM_GLIFIC_TEMPLATE_ID_TEAM5000, $messages[0]['body']['variables']['input']['templateId'], 'the Team 5000 template');
check_same(2, $messages[0]['body']['variables']['input']['templateId'], 'the local copy\'s Team 5000 template is 2');
