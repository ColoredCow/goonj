<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: makes production's contribution pages, with their price sets
 * and profiles, from production-snapshot.json (the private configuration folder) (`contribution_pages`).
 * Payments go to the local Dummy processor; campaigns are linked when the local
 * copy has one of that name. Run by local/setup.sh after local-apply-snapshot.php:
 *   cv scr local/scripts/local-apply-contribution-pages.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';
$snapshot = goonj_local_snapshot();
$cp = $snapshot['contribution_pages'] ?? NULL;
if (!$cp) {
  return;
}

// Fields that are ids in production, or set by CiviCRM itself.
$strip = fn(array $row, array $more = []) => array_diff_key($row, array_flip(array_merge(['id', 'domain_id', 'financial_type_id:name'], $more)));
$financialType = function (?string $name) {
  return $name ? \Civi\Api4\FinancialType::get(FALSE)->addWhere('name', '=', $name)->execute()->first()['id'] ?? NULL : NULL;
};
$save = fn(string $entity, array $record, array $match) => civicrm_api4($entity, 'save', ['records' => [$record], 'match' => $match, 'checkPermissions' => FALSE])->first()['id'];

$daoSave = function (CRM_Core_DAO $dao, array $record) {
  $dao->copyValues(array_filter($record, fn($v) => $v !== NULL));
  $dao->save();
  return $dao->id;
};

// Price sets, fields and values; production id => local id.
$setIds = $fieldIds = $valueIds = [];
foreach ($cp['price_sets'] as $set) {
  $setIds[$set['id']] = $save('PriceSet', $strip($set) + ['financial_type_id' => $financialType($set['financial_type_id:name'] ?? NULL)], ['name']);
}
foreach ($cp['price_fields'] as $field) {
  // Written as stored: saving a field through the API again also rewrites its options.
  $record = ['price_set_id' => $setIds[$field['price_set_id']]] + $strip($field, ['price_set_id']);
  $record['id'] = \Civi\Api4\PriceField::get(FALSE)->addWhere('price_set_id', '=', $record['price_set_id'])->addWhere('name', '=', $record['name'])->execute()->first()['id'] ?? NULL;
  $fieldIds[$field['id']] = $daoSave(new CRM_Price_DAO_PriceField(), $record);
}
foreach ($cp['price_field_values'] as $value) {
  // Production's amount options have no label, which the API refuses; write them as stored.
  $record = ['price_field_id' => $fieldIds[$value['price_field_id']], 'financial_type_id' => $financialType($value['financial_type_id:name'] ?? NULL)] + $strip($value, ['price_field_id', 'financial_type_id']);
  $record['id'] = \Civi\Api4\PriceFieldValue::get(FALSE)->addWhere('price_field_id', '=', $record['price_field_id'])->addWhere('name', '=', $record['name'])->execute()->first()['id'] ?? NULL;
  $valueIds[$value['id']] = $daoSave(new CRM_Price_DAO_PriceFieldValue(), $record);
}

// Profiles: the group, then its fields exactly as production has them.
$groupIds = [];
foreach ($cp['uf_groups'] as $group) {
  $groupIds[$group['id']] = $save('UFGroup', $strip($group, ['created_id', 'created_date', 'limit_listings_group_id', 'add_to_group_id']), ['name']);
  \Civi\Api4\UFField::delete(FALSE)->addWhere('uf_group_id', '=', $groupIds[$group['id']])->execute();
}
foreach ($cp['uf_fields'] as $field) {
  $field['field_name'] = goonj_local_custom_ids($field['field_name']);
  civicrm_api4('UFField', 'create', ['values' => ['uf_group_id' => $groupIds[$field['uf_group_id']]] + $strip($field, ['uf_group_id']), 'checkPermissions' => FALSE]);
}

$dummy = \Civi\Api4\PaymentProcessor::get(FALSE)
  ->addWhere('payment_processor_type_id:name', '=', 'Dummy')->addWhere('is_test', '=', FALSE)
  ->execute()->first()['id'] ?? NULL;

$pageIds = [];
foreach ($cp['pages'] as $page) {
  $record = $strip($page, ['campaign_id.name', 'campaign_id.title', 'default_amount_id']);
  $record['financial_type_id'] = $financialType($page['financial_type_id:name'] ?? NULL);
  $record['payment_processor'] = $dummy ? [$dummy] : NULL;
  $record['campaign_id'] = empty($page['campaign_id.name']) ? NULL
    : (\Civi\Api4\Campaign::get(FALSE)->addWhere('name', '=', $page['campaign_id.name'])->execute()->first()['id'] ?? NULL);
  $record['default_amount_id'] = $valueIds[$page['default_amount_id'] ?? 0] ?? NULL;
  $pageIds[$page['id']] = $save('ContributionPage', $record, ['name']);
}

foreach ($cp['price_set_entities'] as $link) {
  if (isset($pageIds[$link['entity_id']], $setIds[$link['price_set_id']])) {
    CRM_Price_BAO_PriceSet::addTo('civicrm_contribution_page', $pageIds[$link['entity_id']], $setIds[$link['price_set_id']]);
  }
}
foreach ($cp['uf_joins'] as $join) {
  if (isset($pageIds[$join['entity_id']], $groupIds[$join['uf_group_id']])) {
    $save('UFJoin', ['entity_id' => $pageIds[$join['entity_id']], 'uf_group_id' => $groupIds[$join['uf_group_id']]] + $strip($join, ['entity_id', 'uf_group_id']), ['entity_table', 'entity_id', 'module', 'weight']);
  }
}

echo 'Contribution pages: ' . count($pageIds) . ', price sets: ' . count($setIds) . ', profiles: ' . count($groupIds) . ", payments to the Dummy processor\n";
