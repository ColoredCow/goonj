<?php
// Answers only inside the local copy's containers.
if (!getenv('GOONJ_LOCAL')) {
  http_response_code(404);
  exit;
}
/**
 * Stand-ins for Glific (WhatsApp) and Surepass (PAN checks) on a local copy.
 * Each call is appended to /stubs/calls.log and answered the way the real
 * service would; nothing leaves this machine. See local/README.md.
 *
 * PAN: a PAN ending in "Z" answers "not verified" (HTTP 422); any other is verified.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = file_get_contents('php://input');
file_put_contents('/stubs/calls.log', json_encode([
  'at' => date('c'), 'method' => $_SERVER['REQUEST_METHOD'], 'path' => $path, 'body' => json_decode($body, TRUE) ?? $body,
]) . "\n", FILE_APPEND);
header('Content-Type: application/json');

// Glific: login
if (str_ends_with($path, '/glific/api/v1/session')) {
  echo json_encode(['data' => ['access_token' => 'local-stub-token', 'renewal_token' => 'local-stub-renewal']]);
  return;
}
// Glific: GraphQL. Answers in the shape civiglific's GlificClient reads.
if (str_ends_with($path, '/glific/api/') || str_ends_with($path, '/glific/api')) {
  $q = json_decode($body, TRUE)['query'] ?? '';
  $id = (string) random_int(1000, 9999);
  $input = json_decode($body, TRUE)['variables']['input'] ?? [];
  $contact = ['id' => '1', 'name' => 'Test', 'phone' => '910000000000'];
  $answers = [
    'createAndSendMessage' => ['createAndSendMessage' => ['message' => ['id' => $id, 'templateId' => $input['templateId'] ?? NULL], 'errors' => NULL]],
    'createMessageMedia' => ['createMessageMedia' => ['messageMedia' => ['id' => $id, 'url' => 'http://stubs/media/' . $id], 'errors' => NULL]],
    'createContact' => ['createContact' => ['contact' => $contact, 'errors' => NULL]],
    'updateContact' => ['updateContact' => ['contact' => $contact, 'errors' => NULL]],
    'optinContact' => ['optinContact' => ['contact' => $contact, 'errors' => NULL]],
    'contacts' => ['contacts' => []],
    'group' => ['group' => ['group' => ['contacts' => []]]],
    'groups' => ['groups' => []],
    'contact' => ['contact' => ['contact' => $contact]],
  ];
  foreach ($answers as $op => $data) {
    if (preg_match('/\b' . $op . '\s*\(/', $q) || preg_match('/\b' . $op . '\s*\{/', $q)) {
      echo json_encode(['data' => $data]);
      return;
    }
  }
  echo json_encode(['data' => NULL, 'errors' => [['message' => 'No stand-in answer for this query']]]);
  return;
}
// Surepass: PAN verification
if (str_starts_with($path, '/surepass')) {
  $pan = strtoupper(json_decode($body, TRUE)['id_number'] ?? '');
  if (str_ends_with($pan, 'Z')) {
    http_response_code(422);
    echo json_encode(['success' => FALSE, 'status_code' => 422, 'message' => 'Invalid PAN (local stand-in)']);
    return;
  }
  echo json_encode(['success' => TRUE, 'status_code' => 200, 'data' => ['pan_number' => $pan, 'full_name' => 'TEST PERSON']]);
  return;
}
http_response_code(404);
echo json_encode(['error' => 'No stand-in for ' . $path]);
