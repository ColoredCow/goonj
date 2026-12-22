<?php
// user: mmt_and_accounts_chapter_team
/**
 * A chapter team can't open "Contributions whose contacts have no email".
 */
require_once dirname(__DIR__) . '/lib/check.php';

check(!CRM_Core_Permission::check('send whatsapp receipts in bulk'), 'the permission is not granted');
$route = CRM_Core_Menu::get('civicrm/contributions/no-email');
check(($route['path'] ?? NULL) === 'civicrm/contributions/no-email', 'the search\'s page exists');
check(!CRM_Core_Permission::checkMenuItem($route), 'the search\'s page doesn\'t open for this role');
