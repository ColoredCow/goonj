<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: applies local/production-snapshot.json, production's settings
 * and other configuration that isn't kept as managed entities. Run by local/setup.sh:
 *   cv scr local/scripts/local-apply-snapshot.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';

$file = dirname(__DIR__, 2) . '/local/production-snapshot.json';
$snapshot = json_decode(file_get_contents($file), TRUE);

// Through the Setting API, which stores list settings in CiviCRM's own format.
$values = array_filter($snapshot['settings'], fn($name) => !goonj_snapshot_skipped_setting($name), ARRAY_FILTER_USE_KEY);
\Civi\Api4\Setting::set(FALSE)->setValues($values)->execute();
$settings = count($values);

$applied = [];
foreach ($snapshot['records'] as $record) {
  $values = $record['values'];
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
echo "Production snapshot of {$snapshot['exported']}: $settings settings";
foreach ($applied as $entity => $n) {
  echo ", $n $entity";
}
echo "\n";
