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
 *
 * Glific refuses by phone number (createContact, optinContact) or receiverId
 * (createAndSendMessage), so a check can make each kind of failure:
 *   not 91 and ten digits  createContact/optinContact: error with key "phone"
 *   ends 99                createAndSendMessage: refused, with an error
 *   ends 98                createAndSendMessage: waits 3 s, then accepts
 *   ends 97                createAndSendMessage: HTTP 500
 *   ends 96                createAndSendMessage: top-level GraphQL errors, no data
 *   ends 95                createAndSendMessage: refused, with an error that quotes the number
 *   ends 94                contacts (the lookup by phone): HTTP 500; createContact: error
 *                          with key "phone", "has already been taken", as for a contact
 *                          Glific already has
 *   the file refuse-login  login and renewal answer an error and no token
 * A contact's id is its phone number, so a send can be matched to a number.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = file_get_contents('php://input');
file_put_contents('/stubs/calls.log', json_encode([
  'at' => date('c'), 'method' => $_SERVER['REQUEST_METHOD'], 'path' => $path, 'body' => json_decode($body, TRUE) ?? $body,
]) . "\n", FILE_APPEND);
header('Content-Type: application/json');

// Glific: login and renewal
if (str_ends_with($path, '/glific/api/v1/session') || str_ends_with($path, '/glific/api/v1/session/renew')) {
  if (file_exists(__DIR__ . '/refuse-login')) {
    echo json_encode(['error' => ['message' => 'Refused (stand-in)']]);
    return;
  }
  if (str_ends_with($path, '/renew')) {
    echo json_encode(['data' => ['access_token' => 'local-stub-token-renewed', 'renewal_token' => 'local-stub-renewal']]);
    return;
  }
  echo json_encode(['data' => ['access_token' => 'local-stub-token', 'renewal_token' => 'local-stub-renewal']]);
  return;
}
// Glific: GraphQL. Answers in the shape civiglific's GlificClient reads.
if (str_ends_with($path, '/glific/api/') || str_ends_with($path, '/glific/api')) {
  $q = json_decode($body, TRUE)['query'] ?? '';
  $id = (string) random_int(1000, 9999);
  $variables = json_decode($body, TRUE)['variables'] ?? [];
  $input = $variables['input'] ?? [];
  $contact = ['id' => '1', 'name' => 'Test', 'phone' => '910000000000'];
  $is = fn(string $op) => (bool) preg_match('/\b' . $op . '\s*\(/', $q);
  // createContact and optinContact: the phone decides, and is the contact's id.
  if ($is('createContact') || $is('optinContact')) {
    $op = $is('createContact') ? 'createContact' : 'optinContact';
    $phone = (string) ($op === 'createContact' ? ($input['phone'] ?? '') : ($variables['phone'] ?? ''));
    if (!preg_match('/^91\d{10}$/', $phone)) {
      echo json_encode(['data' => [$op => ['contact' => NULL, 'errors' => [['key' => 'phone', 'message' => 'Phone has invalid format (stand-in)']]]]]);
      return;
    }
    if ($op === 'createContact' && str_ends_with($phone, '94')) {
      echo json_encode(['data' => [$op => ['contact' => NULL, 'errors' => [['key' => 'phone', 'message' => 'Phone has already been taken (stand-in)']]]]]);
      return;
    }
    echo json_encode(['data' => [$op => ['contact' => ['id' => $phone, 'name' => $input['name'] ?? $variables['name'] ?? 'Test', 'phone' => $phone], 'errors' => NULL]]]);
    return;
  }
  // The contact lookup by phone: a number ending 94 gets no answer.
  if ($is('contacts') && str_ends_with((string) ($variables['phone'] ?? ''), '94')) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error (stand-in)']);
    return;
  }
  // createAndSendMessage: the receiver's last two digits decide.
  if ($is('createAndSendMessage')) {
    $receiver = (string) ($input['receiverId'] ?? '');
    if (str_ends_with($receiver, '99')) {
      echo json_encode(['data' => ['createAndSendMessage' => ['message' => NULL, 'errors' => [['key' => 'message', 'message' => 'Message refused (stand-in)']]]]]);
      return;
    }
    if (str_ends_with($receiver, '97')) {
      http_response_code(500);
      echo json_encode(['error' => 'Internal server error (stand-in)']);
      return;
    }
    if (str_ends_with($receiver, '95')) {
      echo json_encode(['data' => ['createAndSendMessage' => ['message' => NULL, 'errors' => [['key' => 'message', 'message' => "Contact +$receiver can't receive this message (stand-in)"]]]]]);
      return;
    }
    if (str_ends_with($receiver, '96')) {
      echo json_encode(['data' => NULL, 'errors' => [['message' => 'Internal error (stand-in)']]]);
      return;
    }
    if (str_ends_with($receiver, '98')) {
      sleep(3);
    }
  }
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
