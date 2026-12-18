<?php
// user: ho_account
/**
 * The confirmation's counts: WhatsAppReceipt.check gives each contribution's result
 * by the bulk rules, without calling Glific or changing anything.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$ids = [
  fixture_contribution(fixture_donor('9000038917')),
  fixture_contribution(fixture_donor('9000038918')),
  fixture_contribution(fixture_donor('9000038919'), ['contribution_status_id:name' => 'Pending']),
  fixture_contribution(fixture_donor('9000038920'), ['Contribution_Details.Is_WhatsApp_Message_Send' => TRUE]),
  fixture_contribution(fixture_donor('9000038921', TRUE)),
  fixture_contribution(fixture_donor(NULL)),
  fixture_contribution(fixture_donor('9000038922'), ['source' => 'Imported from Razorpay']),
];
$before = array_map('contribution_row', $ids);
sleep(1);
$off = stub_offset();
$rows = (array) \Civi\Api4\WhatsAppReceipt::check()->setContributionIds($ids)->execute();
check_same($ids, array_column($rows, 'id'), 'one row per contribution, in order');
check_same(['send', 'send', 'not_completed', 'already_sent', 'has_email', 'no_phone', 'no_receipt_number'], array_column($rows, 'result'), 'results');
check_same(['send', 'send', 'skipped', 'skipped', 'skipped', 'failed', 'failed'], array_column($rows, 'outcome'), 'outcomes');
check_same([], stub_calls_since($off), 'no Glific call');
check_same($before, array_map('contribution_row', $ids), 'nothing changed');
check_same(['', '', 'Contribution is not Completed', 'WhatsApp receipt already sent', 'Contact has an email address (the receipt goes by email instead)', 'No phone number on the contact', 'The contribution has no receipt number'], array_column($rows, 'reason_text'), 'each reason in the dialog\'s words');

// The dialog's module is loaded with SearchKit's actions.
$angular = \Civi::service('angular');
check(isset($angular->getModules()['crmWhatsAppReceipt']), 'the dialog\'s Angular module is registered');
check(in_array('crmWhatsAppReceipt', $angular->getModules()['crmSearchTasks']['requires'], TRUE), 'SearchKit\'s actions load the dialog');
check(isset($angular->getPartials('crmWhatsAppReceipt')['~/crmWhatsAppReceipt/whatsAppReceiptTask.html']), 'the dialog\'s template is served');
