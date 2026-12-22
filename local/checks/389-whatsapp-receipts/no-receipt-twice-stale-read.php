<?php
// user: ho_account
/**
 * A save of a contribution reads it before a bulk run ticks it; the run then
 * ticks it, commits and lets go of the lock; the save's single send takes the
 * lock. Inside the save's transaction a plain read still shows "not sent" (the
 * database keeps the transaction's first view), so the send reads the tick with
 * a locking read, which shows the latest saved value: no second message.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

$id = fixture_contribution(fixture_donor('9000052001'));
$field = \Civi\Api4\CustomField::get(FALSE)
  ->addSelect('column_name', 'custom_group_id.table_name')
  ->addWhere('custom_group_id.name', '=', 'Contribution_Details')
  ->addWhere('name', '=', 'Is_WhatsApp_Message_Send')
  ->execute()->single();
$table = $field['custom_group_id.table_name'];
$column = $field['column_name'];

$tx = new CRM_Core_Transaction();
// The save writes the contribution first (CiviCRM's transaction really begins
// at its first write), then reads it: from then on its view is fixed.
CRM_Core_DAO::executeQuery('UPDATE civicrm_contribution SET source = source WHERE id = %1', [1 => [$id, 'Integer']]);
check_same('0', (string) CRM_Core_DAO::singleValueQuery("SELECT `$column` FROM `$table` WHERE entity_id = %1", [1 => [$id, 'Integer']]), 'the save reads "not sent"');

// Meanwhile the bulk run ticks it and commits, on its own connection.
$dsn = DB::parseDSN(CIVICRM_DSN);
$other = new mysqli($dsn['hostspec'], $dsn['username'], $dsn['password'], $dsn['database'], (int) ($dsn['port'] ?: 3306));
$other->query("UPDATE `$table` SET `$column` = 1 WHERE entity_id = " . (int) $id);
$other->close();
check_same('0', (string) CRM_Core_DAO::singleValueQuery("SELECT `$column` FROM `$table` WHERE entity_id = %1", [1 => [$id, 'Integer']]), 'a plain read in the save still shows "not sent"');

$off = stub_offset();
$row = ReceiptSender::send($id, ReceiptSender::SINGLE);
$tx->rollback()->commit();
check_same('already_sent', $row['reason'], 'the single send sees the bulk run\'s tick');
check_same(0, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'no second message');
