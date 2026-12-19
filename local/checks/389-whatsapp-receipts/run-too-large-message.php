<?php
// user: ho_account
/**
 * A selection too large for one run is refused, and HO Account is told why: the
 * message names the limit, not CiviCRM's "Sorry an error occurred". Goes through
 * CiviCRM's own AJAX handler, as the dialog's call does.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

check(!CRM_Core_Permission::check('view debug output'), 'HO Account has no "view debug output", so CiviCRM hides an error\'s own text unless it is marked to show');
$max = BulkRun::maxContributions([1000000]);
$ids = range(1000000, 1000000 + $max);
$before = whatsapp_run_count();
$page = new CRM_Api4_Page_AJAX();
$response = (new ReflectionMethod($page, 'execute'))->invoke($page, 'WhatsAppReceipt', 'start', ['contributionIds' => $ids]);
check_same(
  sprintf('Too many contributions for one run: %d selected. Select at most %d at a time, and send the rest in another run.', count($ids), $max),
  $response['error_message'] ?? NULL,
  'the message HO Account sees'
);
check_same($before, whatsapp_run_count(), 'no run made');
