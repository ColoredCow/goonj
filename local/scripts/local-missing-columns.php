<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only. A few of production's text fields are 10,000 characters long;
 * with utf8mb4 they no longer fit in their table's 64 KB row, so CiviCRM can't add
 * their column on a fresh database. This adds any missing custom-field column as TEXT.
 * Run by local/setup.sh: cv scr local/scripts/local-missing-columns.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
$fields = \Civi\Api4\CustomField::get(FALSE)
  ->addSelect('column_name', 'custom_group_id.table_name')
  ->execute();
foreach ($fields as $f) {
  $table = $f['custom_group_id.table_name'];
  if (!CRM_Core_BAO_SchemaHandler::checkIfFieldExists($table, $f['column_name'], FALSE)) {
    CRM_Core_DAO::executeQuery("ALTER TABLE `$table` ADD COLUMN `{$f['column_name']}` TEXT NULL");
    echo "Added {$table}.{$f['column_name']} as TEXT (local only)\n";
  }
}
