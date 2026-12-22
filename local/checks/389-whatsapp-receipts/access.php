<?php
// user: ho_account,civicrm_admin
/**
 * HO Account and CiviCRM Admin get "Send Receipt via WhatsApp" on the agreed
 * searches only: not on a chapter's report, nor on other contribution searches.
 */
require_once dirname(__DIR__) . '/lib/check.php';

foreach ([
  ['Contributions_Summary_Report', 'Contributions_Summary_Report'],
  ['Contributions_Summary_Report', 'Contributions_Summary_Report_Table_2'],
  ['Cash_Cheque_Contributions_Summary_Report', 'Cash_Cheque_Contributions_Summary_Report'],
  ['Contributions_whose_contacts_have_no_email', 'Contributions_whose_contacts_have_no_email_Table'],
] as [$search, $display]) {
  check(in_array('whatsapp_receipt', search_task_names($search, $display), TRUE), "the action is on $search ($display)");
}
foreach ([
  ['Chennai_Chapter_Backend_Contributions_Report', 'Chennai_Chapter_Backend_Contributions_Report'],
  ['All_Contributions_Failed_and_Completed_', 'All_Contributions_Failed_and_Completed_'],
] as [$search, $display]) {
  check(!in_array('whatsapp_receipt', search_task_names($search, $display), TRUE), "the action is not on $search");
}
check(CRM_Core_Permission::check('send whatsapp receipts in bulk'), 'the permission is granted');
$task = array_values(array_filter((array) \Civi\Api4\SearchDisplay::getSearchTasks()->setSavedSearch('Contributions_Summary_Report')->setDisplay('Contributions_Summary_Report')->execute(), fn($t) => $t['name'] === 'whatsapp_receipt'))[0];
check_same('Send Receipt via WhatsApp', $task['title'], 'the action\'s title');
check_same('crmWhatsAppReceipt', $task['module'], 'the action\'s dialog module');
