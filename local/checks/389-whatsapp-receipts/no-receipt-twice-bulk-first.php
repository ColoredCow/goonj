<?php
// user: ho_account
/**
 * A bulk send of a contribution is waiting on Glific when someone saves its form
 * with "Send Receipt via WhatsApp". The form's save holds the contribution's rows
 * until it commits; the bulk send holds the receipt's lock until it has ticked.
 * Neither may wait out the other: one message, the bulk send records it as sent,
 * and the form's save doesn't hang. Its receipt was made before (an earlier failed
 * single send), so making the PDF again doesn't write to the contribution.
 * The stand-in waits 3 s on numbers ending 98.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$id = fixture_contribution(fixture_donor('9000039098'));
CRM_Core_DAO::executeQuery('UPDATE civicrm_contribution SET receipt_date = NOW() WHERE id = %1', [1 => [$id, 'Integer']]);
$off = stub_offset();
$sends = fn() => count(stub_graphql_calls_since($off, 'createAndSendMessage'));
$bulk = check_process_start("echo json_encode(\\Civi\\WhatsAppReceipt\\ReceiptSender::send($id, 'bulk'));");
// The form saves once the bulk send is waiting on Glific.
for ($i = 0; $i < 600 && !$sends(); $i++) {
  usleep(50000);
}
check_same(1, $sends(), 'the bulk send reached Glific');
// The form's save is its own request, as on screen (the hook handles a contribution
// once per request, and this one made it).
$form = check_process_start("\$t = microtime(TRUE); \$tx = new CRM_Core_Transaction();"
  . " \\Civi\\Api4\\Contribution::update(FALSE)->addValue('Contribution_Details.Send_Receipt_via_WhatsApp:name', 'Send_Receipt_via_WhatsApp')->addWhere('id', '=', $id)->execute();"
  . " \$tx->commit(); echo round(microtime(TRUE) - \$t, 1);");
$seconds = (float) trim(check_process_result($form));
$there = json_decode(check_process_result($bulk), TRUE);
check_same('sent', $there['reason'] ?? 'no answer', 'the bulk send records it as sent');
check_same(1, $sends(), 'one message');
check_same(TRUE, (bool) contribution_row($id)['Contribution_Details.Is_WhatsApp_Message_Send'], 'ticked sent');
check($seconds < 20, "the form's save doesn't hang ($seconds s)");
