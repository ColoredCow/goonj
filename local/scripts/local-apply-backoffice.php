<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: makes production's back office on this copy, from
 * production-backoffice.json in the private configuration folder: groups (no
 * members), saved searches and their displays, Goonj's own forms (Afform), the
 * menu, and the access rules (ACL roles, ACLs and which group holds which role).
 * Production's ids are mapped to this copy's by name. Run by local/setup.sh:
 *   cv scr local/scripts/local-apply-backoffice.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';
$file = goonj_local_config_file('production-backoffice.json');
if (!is_file($file)) {
  echo "Back office: no production-backoffice.json in the configuration folder, skipped\n";
  return;
}
$raw = file_get_contents($file);
// Links to production or staging (in menus, searches and forms) point at this copy instead.
$hosts = json_decode($raw, TRUE)['production_hosts'] ?? [];
// Longest first, so staging-crm.example.org is replaced before crm.example.org.
usort($hosts, fn($x, $y) => strlen($y) - strlen($x));
foreach ($hosts as $host) {
  $raw = str_replace(["https://$host", "https:\\/\\/$host", "http://$host"], 'http://localhost:8080', $raw);
  // A link written without its scheme.
  $raw = str_replace($host, 'localhost:8080', $raw);
}
$bo = json_decode($raw, TRUE);
// Optional second argument: only these forms, e.g. `forms afformOne,afformTwo`.
$onlyForms = empty($argv[2]) ? NULL : explode(',', $argv[2]);
// Optional: only some parts, e.g. `cv scr local-apply-backoffice.php menu,access`.
$parts = empty($argv[1]) ? ['groups', 'searches', 'forms', 'menu', 'access'] : explode(',', $argv[1]);
$groupIds = $searchIds = $menuIds = [];
$displays = $forms = 0;
$lookup = fn(string $entity, array $rows) => array_column(array_map(fn($r) => ['old' => $r['id'], 'new' => civicrm_api4($entity, 'get', ['select' => ['id'], 'where' => [['name', '=', $r['name']]], 'checkPermissions' => FALSE])->first()['id'] ?? NULL], $rows), 'new', 'old');
$save = fn(string $entity, array $record, array $match) => civicrm_api4($entity, 'save', ['records' => [$record], 'match' => $match, 'checkPermissions' => FALSE])->first()['id'] ?? NULL;
$without = fn(array $row, array $keys) => array_diff_key($row, array_flip($keys));

// Groups, without members; smart groups and parents are linked once searches exist.
if (!in_array('groups', $parts)) {
  $groupIds = $lookup('Group', $bo['groups']);
}
else foreach ($bo['groups'] as $group) {
  $groupIds[$group['id']] = $save('Group', $without($group, ['id', 'saved_search_id', 'parents', 'children']), ['name']);
}

// Saved searches, then their displays.
if (!in_array('searches', $parts)) {
  $searchIds = $lookup('SavedSearch', $bo['saved_searches']);
}
else {
foreach ($bo['saved_searches'] as $search) {
  $record = $without($search, ['id', 'search_custom_id', 'mapping_id']);
  $record['api_params'] = json_decode(goonj_local_custom_ids(json_encode($record['api_params'] ?? [])), TRUE);
  $searchIds[$search['id']] = $save('SavedSearch', $record, ['name']);
}
$displays = 0;
foreach ($bo['search_displays'] as $display) {
  if (!isset($searchIds[$display['saved_search_id']])) {
    continue;
  }
  $record = ['saved_search_id' => $searchIds[$display['saved_search_id']]] + $without($display, ['id', 'saved_search_id']);
  $record['settings'] = json_decode(goonj_local_custom_ids(json_encode($record['settings'] ?? [])), TRUE);
  $save('SearchDisplay', $record, ['saved_search_id', 'name']);
  $displays++;
}
}

if (in_array('groups', $parts) || in_array('searches', $parts)) foreach ($bo['groups'] as $group) {
  $values = [];
  if (!empty($group['saved_search_id']) && isset($searchIds[$group['saved_search_id']])) {
    $values['saved_search_id'] = $searchIds[$group['saved_search_id']];
  }
  $parents = array_values(array_filter(array_map(fn($id) => $groupIds[$id] ?? NULL, (array) ($group['parents'] ?? []))));
  if ($parents) {
    $values['parents'] = $parents;
  }
  if ($values) {
    \Civi\Api4\Group::update(FALSE)->addWhere('id', '=', $groupIds[$group['id']])->setValues($values)->execute();
  }
}

// Goonj's own forms (slow: each save rewrites CiviCRM's caches).
if (in_array('forms', $parts)) foreach ($bo['afforms'] as $afform) {
  if ($onlyForms && !in_array($afform['name'], $onlyForms)) {
    continue;
  }
  $record = $without($afform, ['has_local', 'has_base']);
  $record['layout'] = json_decode(goonj_local_custom_ids(json_encode($record['layout'] ?? [])), TRUE);
  civicrm_api4('Afform', 'save', ['records' => [$record], 'checkPermissions' => FALSE]);
  $forms++;
}

// The menu, exactly as production's: replaced as a whole, parents mapped in id order.
$domain = CRM_Core_Config::domainID();
if (in_array('menu', $parts)) {
// The API refuses to delete an item with children; the table's own cascade does it.
CRM_Core_DAO::executeQuery('DELETE FROM civicrm_navigation WHERE domain_id = %1', [1 => [$domain, 'Integer']]);
$items = $bo['navigation'];
usort($items, fn($a, $b) => $a['id'] <=> $b['id']);
$pending = $items;
while ($pending) {
  $left = [];
  foreach ($pending as $item) {
    if (!empty($item['parent_id']) && !isset($menuIds[$item['parent_id']])) {
      $left[] = $item;
      continue;
    }
    $record = $without($item, ['id', 'parent_id', 'domain_id']) + ['domain_id' => $domain];
    $record['parent_id'] = empty($item['parent_id']) ? NULL : $menuIds[$item['parent_id']];
    $menuIds[$item['id']] = civicrm_api4('Navigation', 'create', ['values' => $record, 'checkPermissions' => FALSE])->first()['id'];
  }
  if (count($left) === count($pending)) {
    break;
  }
  $pending = $left;
}
CRM_Core_BAO_Navigation::resetNavigation();
}

// Access rules: ACL roles, the rules, and which group holds which role.
if (in_array('access', $parts)) {
$roleValues = [];
foreach ($bo['acl_roles'] as $role) {
  $save('OptionValue', ['option_group_id:name' => 'acl_role'] + $without($role, ['id']), ['option_group_id', 'name']);
  $roleValues[$role['value']] = \Civi\Api4\OptionValue::get(FALSE)->addWhere('option_group_id:name', '=', 'acl_role')->addWhere('name', '=', $role['name'])->execute()->first()['value'];
}
$objectId = function (?string $table, $id) use ($groupIds, $searchIds) {
  return match ($table) {
    'civicrm_group', 'civicrm_saved_search' => $table === 'civicrm_group' ? ($groupIds[$id] ?? NULL) : ($searchIds[$id] ?? NULL),
    default => $id,
  };
};
\Civi\Api4\ACL::delete(FALSE)->addWhere('id', '>', 0)->execute();
foreach ($bo['acls'] as $acl) {
  $record = $without($acl, ['id']);
  if (($acl['entity_table'] ?? '') === 'civicrm_acl_role') {
    $record['entity_id'] = $roleValues[$acl['entity_id']] ?? $acl['entity_id'];
  }
  $record['object_id'] = $objectId($acl['object_table'] ?? NULL, $acl['object_id'] ?? NULL);
  civicrm_api4('ACL', 'create', ['values' => $record, 'checkPermissions' => FALSE]);
}
\Civi\Api4\ACLEntityRole::delete(FALSE)->addWhere('id', '>', 0)->execute();
foreach ($bo['acl_entity_roles'] as $link) {
  $record = $without($link, ['id']);
  $record['acl_role_id'] = $roleValues[$link['acl_role_id']] ?? $link['acl_role_id'];
  if (($link['entity_table'] ?? '') === 'civicrm_group') {
    $record['entity_id'] = $groupIds[$link['entity_id']] ?? NULL;
  }
  if ($record['entity_id']) {
    civicrm_api4('ACLEntityRole', 'create', ['values' => $record, 'checkPermissions' => FALSE]);
  }
}
Civi::cache('fields')->flush();
CRM_ACL_BAO_Cache::resetCache();
}

echo 'Back office: ' . count($groupIds) . ' groups, ' . count($searchIds) . " searches, $displays displays, $forms forms, " . count($menuIds) . ' menu items, ' . (in_array('access', $parts) ? count($bo['acls']) : 0) . ' access rules (' . implode(', ', $parts) . ")\n";
