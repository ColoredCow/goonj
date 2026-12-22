<?php
// user: admin
/**
 * The Glific stand-in refuses what its rules say it refuses (local/README.md,
 * "Stand-ins for outside services"), and accepts everything else.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$http = new \GuzzleHttp\Client(['http_errors' => FALSE, 'timeout' => 20]);
$graphql = function (string $query, array $variables) use ($http): array {
  $response = $http->post('http://stubs/glific/api/', ['json' => ['query' => $query, 'variables' => $variables]]);
  return ['status' => $response->getStatusCode(), 'json' => json_decode((string) $response->getBody(), TRUE)];
};
$createContact = 'mutation($input: ContactInput!) { createContact(input: $input) { contact { id } errors { key message } } }';
$optinContact = 'mutation optinContact($phone: String!, $name: String) { optinContact(phone: $phone, name: $name) { contact { id } errors { key message } } }';
$send = 'mutation CreateAndSendMessage($input: MessageInput!) { createAndSendMessage(input: $input) { message { id templateId } errors { key message } } }';
$message = fn(string $receiverId) => ['input' => ['receiverId' => $receiverId, 'mediaId' => '1', 'templateId' => 1, 'params' => ['Test', 'LOCAL/1'], 'type' => 'DOCUMENT', 'isHsm' => TRUE]];

$r = $graphql($createContact, ['input' => ['name' => 'Short Test', 'phone' => '900000012']]);
check_same('phone', $r['json']['data']['createContact']['errors'][0]['key'] ?? NULL, 'createContact 900000012: error key');
check(array_key_exists('contact', $r['json']['data']['createContact'] ?? []) && $r['json']['data']['createContact']['contact'] === NULL, 'createContact 900000012: contact is null');

$r = $graphql($optinContact, ['phone' => '900000012', 'name' => 'Short Test']);
check_same('phone', $r['json']['data']['optinContact']['errors'][0]['key'] ?? NULL, 'optinContact 900000012: error key');

$r = $graphql($createContact, ['input' => ['name' => 'Good Test', 'phone' => '919000038901']]);
check_same('919000038901', $r['json']['data']['createContact']['contact']['id'] ?? NULL, 'createContact 919000038901: the phone is the contact id');

$r = $graphql($send, $message('919000038999'));
check_same('Message refused (stand-in)', $r['json']['data']['createAndSendMessage']['errors'][0]['message'] ?? NULL, 'createAndSendMessage 919000038999: refused');
check(array_key_exists('message', $r['json']['data']['createAndSendMessage'] ?? []) && $r['json']['data']['createAndSendMessage']['message'] === NULL, 'createAndSendMessage 919000038999: message is null');

$r = $graphql($send, $message('919000038997'));
check_same(500, $r['status'], 'createAndSendMessage 919000038997: HTTP status');

$r = $graphql($send, $message('919000038996'));
check(array_key_exists('data', $r['json'] ?? []) && $r['json']['data'] === NULL, 'createAndSendMessage 919000038996: data is null');
check_same('Internal error (stand-in)', $r['json']['errors'][0]['message'] ?? NULL, 'createAndSendMessage 919000038996: top-level errors');

$lookup = 'query GetContactByPhone($phone: String!) { contacts(filter: { phone: $phone }) { id name phone } }';
$r = $graphql($lookup, ['phone' => '919000038994']);
check_same(500, $r['status'], 'contacts 919000038994: HTTP status');
$r = $graphql($lookup, ['phone' => '919000038901']);
check_same([], $r['json']['data']['contacts'] ?? NULL, 'contacts 919000038901: no contact');
$r = $graphql($createContact, ['input' => ['name' => 'Known Test', 'phone' => '919000038994']]);
check_same(['phone', 'Phone has already been taken (stand-in)'], [$r['json']['data']['createContact']['errors'][0]['key'] ?? NULL, $r['json']['data']['createContact']['errors'][0]['message'] ?? NULL], 'createContact 919000038994: already taken');

$started = microtime(TRUE);
$r = $graphql($send, $message('919000038998'));
check(microtime(TRUE) - $started >= 3, 'createAndSendMessage 919000038998: answers after 3 s');
check(!empty($r['json']['data']['createAndSendMessage']['message']['id']), 'createAndSendMessage 919000038998: accepted');

stub_refuse_login(TRUE);
$login = json_decode((string) $http->post('http://stubs/glific/api/v1/session', ['json' => ['user' => ['phone' => 'x', 'password' => 'y']]])->getBody(), TRUE);
check(empty($login['data']['access_token']), 'login with refuse-login: no access token');
check_same('Refused (stand-in)', $login['error']['message'] ?? NULL, 'login with refuse-login: error');
$renew = json_decode((string) $http->post('http://stubs/glific/api/v1/session/renew', ['headers' => ['Authorization' => 'x']])->getBody(), TRUE);
check(empty($renew['data']['access_token']), 'renewal with refuse-login: no access token');
stub_refuse_login(FALSE);
$login = json_decode((string) $http->post('http://stubs/glific/api/v1/session', ['json' => ['user' => ['phone' => 'x', 'password' => 'y']]])->getBody(), TRUE);
check(!empty($login['data']['access_token']), 'login without refuse-login: access token');

$r = $graphql($send, $message('919000038901'));
check(!empty($r['json']['data']['createAndSendMessage']['message']['id']), 'createAndSendMessage 919000038901: accepted');
