<?php
// user: project_ho_and_accounts,mmt_and_accounts_chapter_team,urban_ops_and_accounts_chapter_team
/**
 * Every other role: no "Send Receipt via WhatsApp" on any of these searches, and
 * the API refuses them, with no Glific call.
 */
require_once dirname(__DIR__) . '/lib/check.php';

foreach ([
  ['Contributions_Summary_Report', 'Contributions_Summary_Report'],
  ['Cash_Cheque_Contributions_Summary_Report', 'Cash_Cheque_Contributions_Summary_Report'],
  ['Chennai_Chapter_Backend_Contributions_Report', 'Chennai_Chapter_Backend_Contributions_Report'],
] as [$search, $display]) {
  check(!in_array('whatsapp_receipt', search_task_names($search, $display), TRUE), "the action is not on $search");
}
check(!CRM_Core_Permission::check('send whatsapp receipts in bulk'), 'the permission is not granted');
$id = fixture_contribution(fixture_donor('9000038916'));
$off = stub_offset();
$refused = FALSE;
try {
  \Civi\Api4\WhatsAppReceipt::check()->setContributionIds([$id])->execute();
}
catch (\Civi\API\Exception\UnauthorizedException $e) {
  $refused = TRUE;
}
check($refused, 'WhatsAppReceipt.check is refused');
check_same([], stub_calls_since($off), 'no Glific call');
