<?php
// user: project_ho_and_accounts,mmt_and_accounts_chapter_team
/**
 * Other roles can't start a run or open the run page.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$id = fixture_contribution(fixture_donor('9000038924'));
$before = whatsapp_run_count();
$off = stub_offset();
$refused = FALSE;
try {
  \Civi\Api4\WhatsAppReceipt::start()->setContributionIds([$id])->execute();
}
catch (\Civi\API\Exception\UnauthorizedException $e) {
  $refused = TRUE;
}
check($refused, 'WhatsAppReceipt.start is refused');
check_same($before, whatsapp_run_count(), 'no run made');
check_same([], stub_calls_since($off), 'no Glific call');
$route = CRM_Core_Menu::get('civicrm/whatsapp-receipts/run');
check(($route['path'] ?? NULL) === 'civicrm/whatsapp-receipts/run', 'the run page\'s route exists');
check(!CRM_Core_Permission::checkMenuItem($route), 'the run page doesn\'t open for this role');
