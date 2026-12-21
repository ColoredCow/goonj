<?php
// user: admin
/**
 * A failed opt-in is logged with the last four digits of the number only, as
 * every other WhatsApp log line is: a bulk run reaches it far more often than a
 * single send did.
 */
require_once dirname(__DIR__) . '/lib/check.php';

(new \CRM\Civiglific\GlificClient())->optinContact('900005271', 'Optin Test');
check(civicrm_log_contains('Glific opt-in error for …5271'), 'the opt-in error is logged with the last four digits');
check(!civicrm_log_contains('900005271'), 'the full number is not in the log');
