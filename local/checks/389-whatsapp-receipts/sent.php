<?php
// user: ho_account
/**
 * A Completed contribution, not sent before, whose donor has a phone and no email:
 * the receipt PDF goes with the default template, and it is ticked sent. Nothing
 * else changes: "Send Receipt via WhatsApp" stays as it was, and no activity is added.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$donor = fixture_donor('9000038901');
$id = fixture_contribution($donor);
$activities = \Civi\Api4\ActivityContact::get(FALSE)->addWhere('contact_id', '=', $donor)->execute()->count();
$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::BULK);

check_same('sent', $row['outcome'], 'outcome');
check_same('sent', $row['reason'], 'reason');
$media = stub_graphql_calls_since($off, 'createMessageMedia');
check_same(1, count($media), 'one document uploaded');
$url = $media[0]['body']['variables']['input']['url'];
check(str_ends_with($url, "receipt_{$id}.pdf"), "the document is this receipt's PDF, got $url");
check(is_file(rtrim(WP_CONTENT_DIR, '/') . CIVICRM_PERSIST_PDF_PATH . "receipt_{$id}.pdf"), 'the PDF is saved');
$messages = stub_graphql_calls_since($off, 'createAndSendMessage');
check_same(1, count($messages), 'one message');
$input = $messages[0]['body']['variables']['input'];
check_same('919000038901', $input['receiverId'], 'sent to the donor\'s number');
check_same(1, $input['templateId'], 'the default template');
$values = contribution_row($id);
$name = \Civi\Api4\Contact::get(FALSE)->addSelect('display_name')->addWhere('id', '=', $donor)->execute()->first()['display_name'];
check_same([$name, $values['invoice_number']], $input['params'], 'template values: name, receipt number');
check_same(TRUE, $values['Contribution_Details.Is_WhatsApp_Message_Send'], 'ticked sent');
check_same(NULL, $values['Contribution_Details.Send_Receipt_via_WhatsApp'], '"Send Receipt via WhatsApp" unchanged');
check_same($activities, \Civi\Api4\ActivityContact::get(FALSE)->addWhere('contact_id', '=', $donor)->execute()->count(), 'no activity added');
