<?php
// user: ho_account
/**
 * The single send keeps today's rules: it sends to a donor who has an email address,
 * and a save of a contribution already ticked sends nothing.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$off = stub_offset();
$id = fixture_contribution(fixture_donor('9000038910', TRUE), [], TRUE);
$messages = stub_graphql_calls_since($off, 'createAndSendMessage');
check_same(1, count($messages), 'sent, although the donor has an email address');
check_same('919000038910', $messages[0]['body']['variables']['input']['receiverId'], 'to the donor\'s number');
check_same(TRUE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'ticked');

$off = stub_offset();
check_process_result(check_process_start("\\Civi\\Api4\\Contribution::update(FALSE)->addValue('Contribution_Details.Send_Receipt_via_WhatsApp:name', 'Send_Receipt_via_WhatsApp')->addWhere('id', '=', $id)->execute();"));
check_same([], stub_calls_since($off), 'saving an already-ticked contribution makes no Glific call');
