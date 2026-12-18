<?php
// user: admin
/**
 * Test mode (CIVICRM_GLIFIC_SEND_ONLY_TO): a listed number is sent; any other is
 * a dry run, and no Glific call carries it, not even a contact lookup.
 */
require_once dirname(__DIR__) . '/lib/check.php';

define('CIVICRM_GLIFIC_SEND_ONLY_TO', '9000038911');
$off = stub_offset();
$sender = new \Civi\WhatsApp\WhatsAppSender();
$listed = $sender->sendDocument('9000038911', 'Listed Test', 'http://x/r.pdf', 1, ['Listed Test', 'LOCAL/26-27/1']);
$other = $sender->sendDocument('9000038912', 'Other Test', 'http://x/r.pdf', 1, ['Other Test', 'LOCAL/26-27/2']);
$calls = stub_calls_since($off);
check_same(TRUE, $listed->sent, 'listed number is sent');
check_same(FALSE, $listed->dryRun, 'listed number is not a dry run');
check_same(TRUE, $other->dryRun, 'unlisted number is a dry run');
check_same(FALSE, $other->sent, 'unlisted number is not sent');
check(!array_filter($calls, fn($c) => str_contains(json_encode($c), '9000038912')), 'no Glific call carries the unlisted number');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'one message, for the listed number');
check(civicrm_log_contains('[WhatsApp] test mode: not sent to 8912'), 'the dry run is logged with the last four digits');
check_same('919000038911', \Civi\WhatsApp\WhatsAppSender::normalisePhone('9000038911'), 'ten digits get 91');
check_same('919000038912', \Civi\WhatsApp\WhatsAppSender::normalisePhone('+91 90000-38912'), 'digits only');
check_same(NULL, \Civi\WhatsApp\WhatsAppSender::normalisePhone(''), 'empty is no phone');
check_same(['919000038911'], \Civi\WhatsApp\WhatsAppSender::sendOnlyTo(), 'the listed numbers, normalised');
