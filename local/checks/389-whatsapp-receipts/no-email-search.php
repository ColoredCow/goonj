<?php
// user: ho_account
/**
 * "Contributions whose contacts have no email" lists the contributions of donors
 * with a phone and no email, and leaves out donors with an email and donors with
 * neither. It and "WhatsApp receipt runs" are in the menu under Contribution
 * Reports, for those who may send in bulk.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$listed = fixture_contribution(fixture_donor('9000038928'));
$hasEmail = fixture_contribution(fixture_donor('9000038929', TRUE));
$neither = fixture_contribution(fixture_donor(NULL));
$sent = fixture_contribution(fixture_donor('9000038930'), ['Contribution_Details.Is_WhatsApp_Message_Send' => TRUE]);
$ids = [$listed, $hasEmail, $neither, $sent];

$rows = \Civi\Api4\SearchDisplay::run()
  ->setSavedSearch('Contributions_whose_contacts_have_no_email')
  ->setDisplay('Contributions_whose_contacts_have_no_email_Table')
  ->setFilters(['id' => $ids])
  ->execute();
$found = array_map(fn($row) => $row['key'], (array) $rows);
sort($found);
$expected = [$listed, $sent];
sort($expected);
check_same($expected, $found, 'listed: the donors with a phone and no email, sent or not');
$row = array_values(array_filter((array) $rows, fn($row) => $row['key'] === $listed))[0];
$text = json_encode(array_column($row['columns'], 'val'), JSON_UNESCAPED_UNICODE);
check(str_contains($text, '9000038928'), 'the row shows the phone number');

$menu = \Civi\Api4\Navigation::get(FALSE)
  ->addSelect('name', 'label', 'url', 'permission', 'parent_id.name', 'weight')
  ->addWhere('name', 'IN', ['Contributions_whose_contacts_have_no_email', 'WhatsApp_receipt_runs'])
  ->addWhere('domain_id', '=', 'current_domain')
  ->execute()->indexBy('name');
foreach (['Contributions_whose_contacts_have_no_email' => 'civicrm/contributions/no-email', 'WhatsApp_receipt_runs' => 'civicrm/whatsapp-receipts/run'] as $name => $url) {
  check(isset($menu[$name]), "menu entry $name exists");
  check_same('Contribution Reports', $menu[$name]['parent_id.name'], "$name is under Contribution Reports");
  check_same($url, $menu[$name]['url'], "$name's address");
  check_same(['send whatsapp receipts in bulk'], (array) $menu[$name]['permission'], "$name's permission");
}
check($menu['WhatsApp_receipt_runs']['weight'] > $menu['Contributions_whose_contacts_have_no_email']['weight'], 'the runs come after the search');
$route = CRM_Core_Menu::get('civicrm/contributions/no-email');
check(($route['path'] ?? NULL) === 'civicrm/contributions/no-email', 'the search\'s page exists');
check(CRM_Core_Permission::checkMenuItem($route), 'the search\'s page opens for this role');

// The form opens on Completed contributions whose receipt hasn't gone on WhatsApp,
// counting a contribution whose "Is WhatsApp Message Send" was never set as not sent.
$never = fixture_contribution(fixture_donor('9000038934'));
[$table, $column] = whatsapp_sent_column();
CRM_Core_DAO::executeQuery("UPDATE `$table` SET `$column` = NULL WHERE entity_id = %1", [1 => [$never, 'Integer']]);
$pending = fixture_contribution(fixture_donor('9000038935'), ['contribution_status_id:name' => 'Pending']);
$form = \Civi\Api4\Afform::get(FALSE)->addWhere('name', '=', 'afsearchContributionsWhoseContactsHaveNoEmail')->setLayoutFormat('deep')->execute()->single();
check_same('civicrm/contributions/no-email', $form['server_route'], 'the form\'s address');
$defaults = [];
$walk = function (array $nodes) use (&$walk, &$defaults) {
  foreach ($nodes as $node) {
    if (($node['#tag'] ?? NULL) === 'af-field' && array_key_exists('afform_default', $node['defn'] ?? [])) {
      $value = $node['defn']['afform_default'];
      $defaults[$node['name']] = ($node['defn']['data_type'] ?? NULL) === 'Boolean' ? ($value == 1) : $value;
    }
    $walk($node['#children'] ?? []);
  }
};
$walk($form['layout']);
check_same(2, count($defaults), 'the form has two defaults (status, WhatsApp)');
$opened = \Civi\Api4\SearchDisplay::run()
  ->setSavedSearch('Contributions_whose_contacts_have_no_email')
  ->setDisplay('Contributions_whose_contacts_have_no_email_Table')
  ->setAfform('afsearchContributionsWhoseContactsHaveNoEmail')
  ->setFilters($defaults)
  ->execute();
$shown = array_values(array_intersect([$listed, $sent, $never, $pending], array_column((array) $opened, 'key')));
sort($shown);
$expected = [$listed, $never];
sort($expected);
check_same($expected, $shown, 'the form opens on not-sent Completed contributions, never-set ones included');
