<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: applies production-snapshot.json (the private configuration folder), production's settings
 * and other configuration that isn't kept as managed entities. Run by local/setup.sh:
 *   cv scr local/scripts/local-apply-snapshot.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';

$snapshot = goonj_local_snapshot();

// Through the Setting API, which stores list settings in CiviCRM's own format.
$values = array_filter($snapshot['settings'], fn($name) => !goonj_snapshot_skipped_setting($name), ARRAY_FILTER_USE_KEY);
\Civi\Api4\Setting::set(FALSE)->setValues($values)->execute();
$settings = count($values);

// WordPress roles and their capabilities, exactly as production has them.
// CiviCRM's permissions on WordPress are these capabilities.
$roles = 0;
foreach ($snapshot['wordpress_roles']['roles'] ?? [] as $name => $role) {
  $wpRole = get_role($name) ?: add_role($name, $role['label']);
  foreach (array_keys($wpRole->capabilities) as $cap) {
    if (!in_array($cap, $role['caps'], TRUE)) {
      $wpRole->remove_cap($cap);
    }
  }
  foreach ($role['caps'] as $cap) {
    $wpRole->add_cap($cap);
  }
  $roles++;
}

$applied = [];
foreach ($snapshot['records'] as $record) {
  $values = $record['values'];
  if ($record['entity'] === 'MessageTemplate') {
    // Production's field ids, as this copy's (goonj_local_custom_ids).
    $values = array_map(fn($v) => is_string($v) ? goonj_local_custom_ids($v) : $v, $values);
  }
  switch ($record['entity']) {
    case 'Domain':
      \Civi\Api4\Domain::update(FALSE)->addWhere('id', '=', CRM_Core_Config::domainID())->setValues($values)->execute();
      break;

    case 'DomainAddress':
      $contactId = \Civi\Api4\Domain::get(FALSE)->addWhere('id', '=', CRM_Core_Config::domainID())->addSelect('contact_id')->execute()->first()['contact_id'];
      \Civi\Api4\Address::save(FALSE)
        ->setRecords([$values + ['contact_id' => $contactId, 'is_primary' => TRUE, 'location_type_id:name' => 'Main']])
        ->setMatch(['contact_id', 'is_primary'])
        ->execute();
      break;

    case 'SiteEmailAddress':
      civicrm_api4('SiteEmailAddress', 'save', ['records' => [$values], 'match' => ['email'], 'checkPermissions' => FALSE]);
      // Production's default replaces CiviCRM's out-of-the-box one.
      if (!empty($values['is_default'])) {
        \Civi\Api4\SiteEmailAddress::delete(FALSE)->addWhere('email', '=', 'info@EXAMPLE.ORG')->execute();
      }
      break;

    default:
      civicrm_api4($record['entity'], 'save', [
        'records' => [$values],
        'match' => $record['match'],
        'checkPermissions' => FALSE,
      ]);
  }
  $applied[$record['entity']] = ($applied[$record['entity']] ?? 0) + 1;
}
echo "Production snapshot of {$snapshot['exported']}: $settings settings, $roles WordPress roles";
foreach ($applied as $entity => $n) {
  echo ", $n $entity";
}
echo "\n";
