<?php
/**
 * Writes the site's configuration into goonjcustom/managed/ as managed entities.
 *
 * Use it to bring changes Goonj made directly on production back into code:
 *   cv scr wp-content/civi-extensions/goonjcustom/cli/export-configuration.php [OUTPUT_DIR]
 * It only reads the database. It writes to OUTPUT_DIR (default: the repo); copy what
 * it wrote into a branch and open a pull request. Two kinds of output:
 *
 * 1. goonjcustom/managed/: ECK entity types, every custom group with its fields and
 *    option lists, and the sub-types those groups hang off. Applied on every site
 *    and every deploy, as managed entities.
 * 2. local/production-snapshot.json: site settings (without secrets, server paths or
 *    URLs), the receipt message templates, financial types, payment methods, PDF
 *    formats, "from" email addresses and the organisation's name and address.
 *    Applied only on local copies (local/README.md), never on staging or production.
 *
 * Everything else (saved searches, forms, menus, other message templates, ACLs)
 * is not in code yet.
 */

use Civi\Api4\ContactType;
use Civi\Api4\CustomGroup;
use Civi\Api4\EckEntityType;
use Civi\Api4\OptionValue;

$root = rtrim($argv[1] ?? dirname(__DIR__, 4), '/');
$out = "$root/wp-content/civi-extensions/goonjcustom/managed";

$files = [];
$seen = [];

/**
 * Adds a record to a file, skipping exact repeats and renaming clashing names.
 */
$add = function (string $file, array $record) use (&$files, &$seen) {
  $record['cleanup'] = 'never';
  $record['update'] = 'unmodified';
  $name = $record['name'];
  $key = json_encode($record['params']);
  if (isset($seen[$name])) {
    if ($seen[$name] === $key) {
      return;
    }
    $name .= '_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', (string) ($record['params']['values']['value'] ?? 'x')), '_');
    if (isset($seen[$name])) {
      return;
    }
    $record['name'] = $name;
  }
  $seen[$name] = $key;
  $files[$file][] = $record;
};

$managed = fn(string $name, string $entity, array $values, array $match) => [
  'name' => $name,
  'entity' => $entity,
  'params' => ['version' => 4, 'values' => $values, 'match' => $match],
];

// 1. ECK entity types.
foreach (EckEntityType::get(FALSE)->addSelect('id', 'name')->addOrderBy('name')->execute() as $type) {
  foreach (EckEntityType::export(FALSE)->setId($type['id'])->execute() as $record) {
    $add('01-entity-types/' . $type['name'], $record);
  }
}

// 2. The sub-types custom groups hang off, by name.
$groups = CustomGroup::get(FALSE)
  ->addSelect('id', 'name', 'extends', 'extends_entity_column_value:name')
  ->addOrderBy('id')
  ->execute();
$subTypes = [];
foreach ($groups as $group) {
  foreach ($group['extends_entity_column_value:name'] ?? [] as $subType) {
    $subTypes[$group['extends']][$subType] = TRUE;
  }
}
$contactTypes = ContactType::get(FALSE)->addSelect('name', 'label', 'parent_id:name', 'description', 'icon', 'is_active')
  ->addWhere('is_reserved', '=', FALSE)->addWhere('parent_id', 'IS NOT NULL')->addOrderBy('id')->execute();
foreach ($contactTypes as $type) {
  $values = ['name' => $type['name'], 'label' => $type['label'], 'parent_id.name' => $type['parent_id:name']];
  foreach (['description', 'icon'] as $field) {
    if (!empty($type[$field])) {
      $values[$field] = $type[$field];
    }
  }
  $add('02-sub-types/ContactType', $managed('ContactType_' . $type['name'], 'ContactType', $values, ['name']));
}
$optionGroupFor = ['Activity' => 'activity_type', 'Event' => 'event_type', 'Participant' => 'event_type'];
foreach ($subTypes as $extends => $names) {
  $where = [['name', 'IN', array_keys($names)]];
  if (isset($optionGroupFor[$extends])) {
    $where[] = ['option_group_id:name', '=', $optionGroupFor[$extends]];
  }
  elseif (str_starts_with($extends, 'Eck_')) {
    $where[] = ['option_group_id:name', '=', 'eck_sub_types'];
    $where[] = ['grouping', '=', substr($extends, 4)];
  }
  else {
    // Contact sub-types, done above.
    continue;
  }
  $options = OptionValue::get(FALSE)
    ->addSelect('option_group_id:name', 'name', 'label', 'value', 'grouping', 'weight', 'description', 'icon', 'filter', 'is_active')
    ->setWhere($where)->addOrderBy('id')->execute();
  foreach ($options as $option) {
    $og = $option['option_group_id:name'];
    $values = ['option_group_id.name' => $og];
    foreach (['name', 'label', 'value', 'grouping', 'description', 'icon', 'filter', 'weight'] as $field) {
      if ($option[$field] !== NULL && $option[$field] !== '' && !($field === 'filter' && !$option[$field])) {
        $values[$field] = $option[$field];
      }
    }
    if (!$option['is_active']) {
      $values['is_active'] = FALSE;
    }
    $match = ['option_group_id', 'name'];
    if (!empty($option['grouping'])) {
      $match[] = 'grouping';
    }
    $name = 'OptionValue_' . preg_replace('/[^A-Za-z0-9]+/', '_', $og . '_' . (!empty($option['grouping']) ? $option['grouping'] . '_' : '') . $option['name']);
    $add('02-sub-types/' . $og, $managed($name, 'OptionValue', $values, $match));
  }
}

// 3. Custom groups, each with its option lists first and its fields last.
$order = ['OptionGroup' => 0, 'OptionValue' => 1, 'CustomGroup' => 2, 'CustomField' => 3];
foreach ($groups as $group) {
  $records = (array) CustomGroup::export(FALSE)->setId($group['id'])->execute();
  foreach ($records as &$record) {
    if ($record['entity'] === 'CustomGroup' && !empty($group['extends_entity_column_value:name'])) {
      unset($record['params']['values']['extends_entity_column_value']);
      $record['params']['values']['extends_entity_column_value:name'] = $group['extends_entity_column_value:name'];
    }
  }
  unset($record);
  usort($records, fn($a, $b) => $order[$a['entity']] <=> $order[$b['entity']]);
  foreach ($records as $record) {
    $add('03-custom-groups/' . $group['name'], $record);
  }
}

// Write the files.
$header = "<?php\n"
  . "// Exported with goonjcustom/cli/export-configuration.php on " . date('j M Y') . ".\n"
  . "// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.\n"
  . "// cleanup 'never': removing this file never deletes the live record.\n\nreturn ";
$count = 0;
foreach ($files as $file => $records) {
  $path = "$out/$file.mgd.php";
  if (!is_dir(dirname($path))) {
    mkdir(dirname($path), 0755, TRUE);
  }
  file_put_contents($path, $header . \CRM_Core_CodeGen_Util_ArraySyntaxConverter::convert(var_export($records, TRUE)) . ";\n");
  $count += count($records);
}
echo count($files) . " files, $count records written to $out\n";

// 4. The snapshot for local copies.
require_once __DIR__ . '/lib/production-snapshot.php';
$snapshot = goonj_production_snapshot();
if (!is_dir("$root/local")) {
  mkdir("$root/local", 0755, TRUE);
}
file_put_contents("$root/local/production-snapshot.json", json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");
echo count($snapshot['settings']) . ' settings and ' . count($snapshot['records']) . " records written to $root/local/production-snapshot.json\n";
