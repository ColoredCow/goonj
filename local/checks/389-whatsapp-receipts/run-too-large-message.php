<?php
// user: ho_account
/**
 * A selection too large for one run is refused, and HO Account is told why: the
 * message names the limit, not CiviCRM's "Sorry an error occurred". The dialog's
 * count (check) refuses it up front, before reading any contribution, and the
 * start refuses it too. Goes through CiviCRM's own AJAX handler, as the dialog's
 * calls do.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

check(!CRM_Core_Permission::check('view debug output'), 'HO Account has no "view debug output", so CiviCRM hides an error\'s own text unless it is marked to show');
$max = BulkRun::maxContributions([1000000]);
$ids = range(1000000, 1000000 + $max);
$before = whatsapp_run_count();
$message = sprintf('Too many contributions for one run: %d selected. Select at most %d at a time, and send the rest in another run.', count($ids), $max);
$page = new CRM_Api4_Page_AJAX();
$execute = new ReflectionMethod($page, 'execute');

$response = $execute->invoke($page, 'WhatsAppReceipt', 'check', ['contributionIds' => $ids]);
check_same($message, $response['error_message'] ?? NULL, 'the dialog\'s count: the message HO Account sees');

$response = $execute->invoke($page, 'WhatsAppReceipt', 'start', ['contributionIds' => $ids]);
check_same($message, $response['error_message'] ?? NULL, 'the start: the message HO Account sees');
check_same($before, whatsapp_run_count(), 'no run made');

// One under the limit is counted as usual.
$response = $execute->invoke($page, 'WhatsAppReceipt', 'check', ['contributionIds' => array_slice($ids, 0, $max)]);
check(!isset($response['error_message']), 'the dialog counts a selection at the limit, got: ' . ($response['error_message'] ?? ''));
