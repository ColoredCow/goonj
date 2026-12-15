<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: compares this copy with production, as recorded in
 * production-snapshot.json (the private configuration folder). Run by bin/local-check. Prints one line per item:
 *   ok    matches production
 *   FAIL  something the local copy is meant to match differs
 *   gap   configuration the local copy doesn't have yet (local/README.md, "Not here yet")
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';

$snapshot = goonj_local_snapshot();
// Settings this copy keeps as its own (local/setup.sh).
$ownSettings = ['environment', 'mailing_backend'];

$norm = function ($v) use (&$norm) {
  if ($v === NULL || $v === '' || $v === FALSE || $v === 0 || $v === '0' || $v === []) {
    return '';
  }
  if (is_array($v)) {
    ksort($v);
    return json_encode(array_map($norm, $v));
  }
  return (string) ($v === TRUE ? 1 : $v);
};

echo "Snapshot of {$snapshot['exported']}\n";

// Settings.
$differ = [];
$here = array_column((array) \Civi\Api4\Setting::get(FALSE)->execute(), 'value', 'name');
foreach ($snapshot['settings'] as $name => $value) {
  if (goonj_snapshot_skipped_setting($name) || in_array($name, $ownSettings, TRUE)) {
    continue;
  }
  if ($norm($here[$name] ?? NULL) !== $norm($value)) {
    $differ[] = $name;
  }
}
echo ($differ ? 'FAIL' : 'ok') . '    Site settings match production (' . count($snapshot['settings']) . ')' . ($differ ? ': differ: ' . implode(', ', $differ) : '') . "\n";

// Records.
$missing = [];
foreach ($snapshot['records'] as $record) {
  $v = $record['values'];
  switch ($record['entity']) {
    case 'Domain':
      $ok = \Civi\Api4\Domain::get(FALSE)->addWhere('id', '=', CRM_Core_Config::domainID())->addWhere('name', '=', $v['name'])->execute()->count();
      $label = 'organisation name';
      break;

    case 'DomainAddress':
      $ok = \Civi\Api4\Address::get(FALSE)->addJoin('Domain AS domain', 'INNER', ['domain.contact_id', '=', 'contact_id'])
        ->addWhere('domain.id', '=', CRM_Core_Config::domainID())->addWhere('city', '=', $v['city'] ?? NULL)->execute()->count();
      $label = 'organisation address';
      break;

    case 'MessageTemplate':
      $local = \Civi\Api4\MessageTemplate::get(FALSE)->addSelect('msg_html', 'msg_subject')
        ->addWhere('workflow_name', '=', $v['workflow_name'])->addWhere('is_default', '=', $v['is_default'])
        ->addWhere('is_reserved', '=', $v['is_reserved'])->execute()->first();
      // Field ids are this copy's (goonj_local_custom_ids).
      $ok = $local && goonj_snapshot_mask($local['msg_html']) === goonj_local_custom_ids($v['msg_html']) && $local['msg_subject'] === goonj_local_custom_ids($v['msg_subject']);
      $label = "message template {$v['workflow_name']}";
      break;

    case 'OptionValue':
      $ok = \Civi\Api4\OptionValue::get(FALSE)->addWhere('option_group_id:name', '=', $v['option_group_id.name'])->addWhere('name', '=', $v['name'])->execute()->count();
      $label = "option {$v['option_group_id.name']}: {$v['name']}";
      break;

    case 'SiteEmailAddress':
      $ok = \Civi\Api4\SiteEmailAddress::get(FALSE)->addWhere('email', '=', $v['email'])->addWhere('is_default', '=', $v['is_default'])->execute()->count();
      $label = "From address {$v['email']}";
      break;

    case 'SiteToken':
      $local = \Civi\Api4\SiteToken::get(FALSE)->addSelect('body_html', 'body_text')->addWhere('name', '=', $v['name'])->execute()->first();
      $ok = $local && goonj_snapshot_mask($local['body_html']) === $v['body_html'] && $local['body_text'] === $v['body_text'];
      $label = "site token {$v['name']}";
      break;

    default:
      $ok = civicrm_api4($record['entity'], 'get', ['where' => [['name', '=', $v['name']]], 'checkPermissions' => FALSE])->count();
      $label = "{$record['entity']} {$v['name']}";
  }
  if (!$ok) {
    $missing[] = $label;
  }
}
echo ($missing ? 'FAIL' : 'ok') . '    Receipt templates, site token, From addresses, financial types, payment and PDF options, organisation (' . count($snapshot['records']) . ')' . ($missing ? ': differ: ' . implode('; ', $missing) : '') . "\n";

// WordPress roles: each of production's roles, with the same capabilities.
$rolesDiffer = [];
foreach ($snapshot['wordpress_roles']['roles'] ?? [] as $name => $role) {
  $wpRole = get_role($name);
  $here = $wpRole ? array_keys(array_filter($wpRole->capabilities)) : NULL;
  if ($here !== NULL) {
    sort($here);
  }
  if ($here !== $role['caps']) {
    $rolesDiffer[] = $name;
  }
}
$roleCount = count($snapshot['wordpress_roles']['roles'] ?? []);
echo ($rolesDiffer ? 'FAIL' : 'ok') . "    WordPress roles and their permissions match production ($roleCount)" . ($rolesDiffer ? ': differ: ' . implode(', ', $rolesDiffer) : '') . "\n";

// Contribution pages: each of production's, by name, with the same title, active state and amounts.
$pagesDiffer = [];
foreach ($snapshot['contribution_pages']['pages'] ?? [] as $page) {
  $here = \Civi\Api4\ContributionPage::get(FALSE)->addWhere('name', '=', $page['name'])
    ->addSelect('title', 'is_active', 'is_recur', 'min_amount', 'max_amount')->execute()->first();
  foreach (['title', 'is_active', 'is_recur', 'min_amount', 'max_amount'] as $key) {
    if (!$here || ($here[$key] ?? NULL) != ($page[$key] ?? NULL)) {
      $pagesDiffer[] = $page['name'];
      break;
    }
  }
}
$pageCount = count($snapshot['contribution_pages']['pages'] ?? []);
echo ($pagesDiffer ? 'FAIL' : 'ok') . "    Contribution pages match production ($pageCount)" . ($pagesDiffer ? ': differ: ' . implode(', ', $pagesDiffer) : '') . "\n";

// No menu item, search or form on this copy links to production or staging.
$boFile = goonj_local_config_file('production-backoffice.json');
if (is_file($boFile)) {
  $hosts = json_decode(file_get_contents($boFile), TRUE)['production_hosts'] ?? [];
  $linking = [];
  foreach (['civicrm_navigation' => 'url', 'civicrm_saved_search' => 'api_params', 'civicrm_search_display' => 'settings'] as $table => $column) {
    foreach ($hosts as $host) {
      $n = CRM_Core_DAO::singleValueQuery("SELECT COUNT(*) FROM $table WHERE $column LIKE %1", [1 => ["%$host%", 'String']]);
      if ($n) {
        $linking[] = "$table: $n to $host";
      }
    }
  }
  foreach (\Civi\Api4\Afform::get(FALSE)->addSelect('*', 'layout')->addWhere('has_local', '=', TRUE)->execute() as $form) {
    foreach ($hosts as $host) {
      if (str_contains(json_encode($form), $host)) {
        $linking[] = "form {$form['name']} to $host";
      }
    }
  }
  echo ($linking ? 'FAIL' : 'ok') . '    No menu, search or form links to production or staging' . ($linking ? ': ' . implode('; ', $linking) : '') . "\n";
}

// Counts. What the local copy covers must be all there; the rest is listed as a gap.
$covered = ['CustomGroup', 'CustomField', 'EckEntityType', 'ContactType', 'FinancialType', 'PaymentProcessor', 'LocationType', 'SiteEmailAddress', 'SiteToken', 'ContributionPage'];
$gaps = [];
foreach ($snapshot['counts'] ?? [] as $entity => $production) {
  try {
    $local = civicrm_api4($entity, 'get', ['select' => ['row_count'], 'checkPermissions' => FALSE])->count();
  }
  catch (\Throwable $e) {
    $local = 0;
  }
  if (in_array($entity, $covered, TRUE)) {
    echo ($local >= $production ? 'ok' : 'FAIL') . "    $entity: $local here, $production on production\n";
  }
  elseif ($local < $production) {
    $gaps[] = "$entity $local/$production";
  }
}
if ($gaps) {
  echo 'gap   Not in the local copy yet (here/production): ' . implode(', ', $gaps) . "\n";
}
