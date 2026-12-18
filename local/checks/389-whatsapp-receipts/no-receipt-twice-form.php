<?php
// user: ho_account
/**
 * Someone saves the contribution form with "Send Receipt via WhatsApp" while a bulk
 * send of the same contribution starts. The form's save keeps its transaction open
 * after the send, so the tick isn't visible until it commits. Still one message.
 * The stand-in waits 3 s on numbers ending 98.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000038998'));
$saved = '/tmp/goonj-check-saved-' . $id;
check_on_end(fn() => is_file($saved) && unlink($saved));
$off = stub_offset();
// The form's save: inside a transaction, which commits 3 s after the save.
$form = check_process_start("\$tx = new CRM_Core_Transaction();"
  . " \\Civi\\Api4\\Contribution::update(FALSE)->addValue('Contribution_Details.Send_Receipt_via_WhatsApp:name', 'Send_Receipt_via_WhatsApp')->addWhere('id', '=', $id)->execute();"
  . " touch('$saved'); sleep(3); \$tx->commit();");
// The bulk send starts once the form's save is done, before it commits.
for ($i = 0; $i < 300 && !is_file($saved); $i++) {
  usleep(100000);
}
check(is_file($saved), 'the form saved');
$bulk = ReceiptSender::send($id, ReceiptSender::BULK);
check_process_result($form);
check_same('already_sent', $bulk['reason'], 'the bulk send finds it already sent');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'one message');
