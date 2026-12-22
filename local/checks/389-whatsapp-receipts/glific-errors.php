<?php
// user: admin
/**
 * Glific answers that aren't an acceptance give a failure with Glific's reason,
 * and the next send still goes: HTTP 500, top-level GraphQL errors, no login.
 * An HTTP 500 on the final send leaves it unknown whether the message went.
 * Every Glific call gives up after a while, so one that hangs can't hold the
 * background worker.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$sender = new \Civi\WhatsApp\WhatsAppSender();
$http500 = $sender->sendDocument('9000038997', 'Fivehundred Test', 'http://x/r.pdf', 1, ['Fivehundred Test', 'LOCAL/26-27/3']);
check_same(FALSE, $http500->sent, 'HTTP 500: not sent');
check_same('unconfirmed', $http500->failure, 'HTTP 500 on the send: the message may have gone');
check((string) $http500->glificMessage !== '', 'HTTP 500: Glific\'s message is kept');

$graphqlErrors = $sender->sendDocument('9000038996', 'Graphql Test', 'http://x/r.pdf', 1, ['Graphql Test', 'LOCAL/26-27/4']);
check_same('glific_rejected', $graphqlErrors->failure, 'GraphQL errors: failure');
check(str_contains((string) $graphqlErrors->glificMessage, 'Internal error (stand-in)'), 'GraphQL errors: Glific\'s message is kept, got ' . check_export($graphqlErrors->glificMessage));

$refused = $sender->sendDocument('9000038999', 'Refused Test', 'http://x/r.pdf', 1, ['Refused Test', 'LOCAL/26-27/5']);
check_same('glific_rejected', $refused->failure, 'refused message: failure');
check_same('Message refused (stand-in)', $refused->glificMessage, 'refused message: Glific\'s message');

$invalid = $sender->sendDocument('900000012', 'Short Test', 'http://x/r.pdf', 1, ['Short Test', 'LOCAL/26-27/6']);
check_same('invalid_phone', $invalid->failure, 'malformed number: invalid_phone');

$none = $sender->sendDocument('', 'Nophone Test', 'http://x/r.pdf', 1, ['Nophone Test', 'LOCAL/26-27/7']);
check_same('no_phone', $none->failure, 'no number: no_phone');

$next = $sender->sendDocument('9000038901', 'Next Test', 'http://x/r.pdf', 1, ['Next Test', 'LOCAL/26-27/8']);
check_same(TRUE, $next->sent, 'the next send still goes');
check((string) $next->messageId !== '', 'the next send has Glific\'s message id');

// No login: no stored token, and Glific refuses to log in.
Civi::settings()->revert('civiglific_access_token');
Civi::settings()->revert('civiglific_renewal_token');
stub_refuse_login(TRUE);
$off = stub_offset();
$noLogin = (new \Civi\WhatsApp\WhatsAppSender())->sendDocument('9000038913', 'Nologin Test', 'http://x/r.pdf', 1, ['Nologin Test', 'LOCAL/26-27/9']);
check_same('glific_rejected', $noLogin->failure, 'no login: failure');
check(str_contains((string) $noLogin->glificMessage, 'no access token'), 'no login: the reason says so, got ' . check_export($noLogin->glificMessage));
check_same(0, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'no login: no message sent');

// Every call gives up: connecting, and waiting for the whole answer.
$guzzle = (fn() => $this->client)->call(new \CRM\Civiglific\GlificClient());
check((float) $guzzle->getConfig('connect_timeout') > 0, 'a time limit on connecting, got ' . check_export($guzzle->getConfig('connect_timeout')));
check((float) $guzzle->getConfig('timeout') > 0 && (float) $guzzle->getConfig('timeout') <= 60, 'a time limit on the whole call, at most a minute, got ' . check_export($guzzle->getConfig('timeout')));
