<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: the cities each state offers in the forms (the cityselector
 * extension's civicrm_city table), from production-cities.json in the private
 * configuration folder. Without them, a form that requires a city can't be
 * submitted. Safe to run again: a city already there is skipped. Run by local/setup.sh:
 *   cv scr local/scripts/local-apply-cities.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
require_once __DIR__ . '/lib/production-snapshot.php';
$file = goonj_local_config_file('production-cities.json');
if (!is_file($file)) {
  echo "Cities: no production-cities.json in the configuration folder, skipped\n";
  return;
}
$states = json_decode(file_get_contents($file), TRUE)['cities'] ?? [];
foreach ($states as $stateId => $state) {
  foreach ($state['cities'] as $city) {
    CRM_Core_DAO::executeQuery(
      'INSERT IGNORE INTO civicrm_city (name, state_province_id) VALUES (%1, %2)',
      [1 => [$city, 'String'], 2 => [$stateId, 'Integer']]
    );
  }
}
$count = CRM_Core_DAO::singleValueQuery('SELECT COUNT(*) FROM civicrm_city');
echo "Cities: $count, in " . count($states) . " states\n";
