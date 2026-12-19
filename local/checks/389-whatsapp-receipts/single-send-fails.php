<?php
// user: ho_account
/**
 * The single send from the contribution form fails (no phone): not ticked, and the
 * person who saved it is told why. Once a phone is added, saving again sends it.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$donor = fixture_donor(NULL);
CRM_Core_Session::singleton()->getStatus(TRUE);
$id = fixture_contribution($donor, [], TRUE);
$values = contribution_row($id);
check_same(FALSE, $values['Contribution_Details.Is_WhatsApp_Message_Send'], 'not ticked');
check_same(NULL, $values['receipt_date'], 'no PDF made, so no receipt date');
$name = \Civi\Api4\Contact::get(FALSE)->addSelect('display_name')->addWhere('id', '=', $donor)->execute()->first()['display_name'];
$statuses = array_values(array_filter(CRM_Core_Session::singleton()->getStatus(TRUE) ?: [], fn($s) => ($s['title'] ?? '') === 'WhatsApp receipt not sent'));
check_same(1, count($statuses), 'one "WhatsApp receipt not sent" message');
check_same('error', $statuses[0]['type'], 'shown as an error, which stays until closed');
check_same("The receipt {$values['invoice_number']} wasn't sent on WhatsApp: No phone number on the contact. Add a phone number to $name, then save this contribution again to send it.", $statuses[0]['text'], 'the message, word for word');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $id no_phone"), 'the failure is in CiviCRM\'s log');

// Add a phone, then save again (a new request, as on the form).
fixture_add_phone($donor, '9000038909');
$off = stub_offset();
check_process_result(check_process_start("\\Civi\\Api4\\Contribution::update(FALSE)->addValue('Contribution_Details.Send_Receipt_via_WhatsApp:name', 'Send_Receipt_via_WhatsApp')->addWhere('id', '=', $id)->execute();"));
$messages = stub_graphql_calls_since($off, 'createAndSendMessage');
check_same(1, count($messages), 'one message on the second save');
check_same('919000038909', $messages[0]['body']['variables']['input']['receiverId'], 'to the new phone');
check_same(TRUE, contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'ticked');
