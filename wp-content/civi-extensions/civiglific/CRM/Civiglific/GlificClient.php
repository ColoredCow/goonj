<?php

namespace CRM\Civiglific;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use CRM\Civiglific\GlificHelper;

/**
 * GlificClient
 * Acts as the API interface for everything Glific.
 */
if (!class_exists('CRM\Civiglific\GlificClient')) {
class GlificClient {

  protected $client;
  protected $token;
  protected $url;

  /**
   * Why the last call failed: a list of ['key' => ..., 'message' => ...].
   *
   * @var array
   */
  protected $lastErrors = [];

  /**
   * Time limits for every call to Glific, in seconds: connecting, and the
   * whole call. A call that hangs gives up, so it can't hold the background
   * worker. BulkRun::LEASE_SECONDS is sized from them.
   */
  const CONNECT_TIMEOUT = 10;
  const TIMEOUT = 30;

  /**
   * The error key for a call that got no clear answer: a timeout, a dropped
   * connection, an error from Glific's server. Glific may have acted on it.
   */
  const NO_ANSWER = 'no_answer';

  /**
   * An HTTP client for Glific, with the time limits. Every call to Glific
   * (queries, the login and the token renewal) goes through one of these.
   */
  public static function http(): Client {
    return new Client(['connect_timeout' => self::CONNECT_TIMEOUT, 'timeout' => self::TIMEOUT]);
  }

  /**
   * The text with every phone number in it replaced by "[number]".
   *
   * Glific's error messages can quote the number they refused, and they are
   * kept: in CiviCRM's log, a result and a bulk run's record. A number here is
   * six digits or more, after an optional "+", with single spaces or hyphens
   * allowed between them.
   */
  public static function hideNumbers(?string $text): ?string {
    return $text === NULL ? NULL : preg_replace('/\+?\d(?:[ -]?\d){5,}/', '[number]', $text);
  }

  public function __construct() {
    $this->client = self::http();
    // The token is fetched on the first Glific call, so a run with nothing
    // to send never contacts Glific.
    $this->token = NULL;
    $this->url = rtrim(CIVICRM_GLIFIC_API_BASE_URL, '/') . '/api/';
  }

  /**
   * Send a GraphQL query to Glific.
   *
   * @param string $query
   *   The GraphQL query or mutation.
   * @param array $variables
   *   Its variables.
   * @param bool $isRetry
   *   TRUE when this is the one retry after Glific answered 401.
   */
  public function query($query, $variables = [], $isRetry = FALSE) {
    $this->lastErrors = [];
    if ($this->token === NULL) {
      $this->token = GlificHelper::getToken();
    }

    if (!$this->token) {
      \Civi::log()->error('Glific API error: no access token, request not sent');
      $this->addErrors([['message' => 'Glific login failed: no access token']], 'request');
      return [];
    }

    try {
      $response = $this->client->post($this->url, [
        'headers' => [
          'Content-Type' => 'application/json',
          'Authorization' => $this->token,
        ],
        'json' => [
          'query' => $query,
          'variables' => $variables,
        ],
      ]);

      $decoded = json_decode((string) $response->getBody(), TRUE);
      if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
        $this->addErrors($decoded['errors'], 'graphql');
      }
      return $decoded;
    }
    catch (ClientException $e) {
      // 401: the token has expired or was replaced by a renewal. Get a fresh
      // token (renewed, or a new login) and send the request once more.
      if (!$isRetry && $e->getResponse()->getStatusCode() === 401) {
        GlificHelper::invalidateAccessToken($this->token);
        $this->token = GlificHelper::getToken();
        return $this->query($query, $variables, TRUE);
      }
      \Civi::log()->error('Glific API error: ' . self::hideNumbers($e->getMessage()));
      $this->addErrors([['message' => 'Glific could not be reached: ' . $e->getMessage()]], 'request');
      return [];
    }
    catch (\Exception $e) {
      // No clear answer (timeout, dropped connection, HTTP 5xx): Glific may
      // have acted on the request.
      \Civi::log()->error('Glific API error: ' . self::hideNumbers($e->getMessage()));
      $this->addErrors([['message' => 'Glific gave no clear answer: ' . $e->getMessage()]], self::NO_ANSWER);
      return [];
    }
  }

  /**
   * Why the last call failed, if it did.
   *
   * @return array
   *   A list of ['key' => string, 'message' => string]: from a request that
   *   was refused or never sent (key "request"), from one that got no clear
   *   answer (key "no_answer", NO_ANSWER), from top-level GraphQL errors (key
   *   "graphql"),
   *   or from the errors of a createContact, optinContact, createMessageMedia
   *   or createAndSendMessage mutation (Glific's own keys). Empty when the
   *   last call raised none.
   */
  public function getLastErrors(): array {
    return $this->lastErrors;
  }

  /**
   * Keep Glific's errors for getLastErrors().
   */
  protected function addErrors(array $errors, string $defaultKey): void {
    foreach ($errors as $error) {
      $this->lastErrors[] = [
        'key' => (string) (is_array($error) ? ($error['key'] ?? $defaultKey) : $defaultKey),
        'message' => self::hideNumbers((string) (is_array($error) ? ($error['message'] ?? json_encode($error)) : $error)),
      ];
    }
  }

  /**
   *
   */
  public function createContact($name, $phone) {
    $query = '
      mutation($input: ContactInput!) {
        createContact(input: $input) {
          contact { id }
          errors { key message }
        }
      }
    ';
    $variables = ['input' => ['name' => $name, 'phone' => $phone]];
    $response = $this->query($query, $variables);
    $this->addErrors($response['data']['createContact']['errors'] ?? [], 'createContact');
    return $response['data']['createContact']['contact']['id'] ?? NULL;
  }

  /**
   *
   */
  public function optinContact($phone, $name = NULL) {
    $query = '
      mutation optinContact($phone: String!, $name: String) {
        optinContact(phone: $phone, name: $name) {
          contact {
            id
            phone
            name
            optinTime
          }
          errors {
            key
            message
          }
        }
      }
    ';
    $variables = ['phone' => $phone, 'name' => $name];
    $response = $this->query($query, $variables);
    if (!empty($response['data']['optinContact']['errors'])) {
      // The last four digits only, as every WhatsApp log line: no phone numbers in the log.
      \Civi::log()->error('Glific opt-in error for …' . substr((string) $phone, -4) . ': ' . self::hideNumbers(json_encode($response['data']['optinContact']['errors'])));
      $this->addErrors($response['data']['optinContact']['errors'], 'optinContact');
    }
    return $response['data']['optinContact']['contact']['id'] ?? NULL;
  }

  /**
   *
   */
  public function addToGroup($contactId, $groupId) {
    $query = '
      mutation($input: ContactGroupInput!) {
        createContactGroup(input: $input) {
          contactGroup { id }
          errors { key message }
        }
      }
    ';
    $variables = ['input' => ['contactId' => $contactId, 'groupId' => $groupId]];
    return $this->query($query, $variables);
  }

  /**
   *
   */
  public function removeFromGroup($contactId, $groupId) {
    $query = '
      mutation updateGroupContacts($input: GroupContactsInput!) {
        updateGroupContacts(input: $input) {
          groupContacts {
            id
            value
            __typename
          }
          numberDeleted
          __typename
        }
      }
    ';
    $variables = [
      'input' => [
        'groupId' => $groupId,
        'addContactIds' => [],
        'deleteContactIds' => [$contactId],
      ],
    ];
    return $this->query($query, $variables);
  }

  /**
   *
   */
  public function getContactsInGroup($groupId) {
    $query = <<<'GQL'
      query GetGroupContacts($groupId: ID!) {
        group(id: $groupId) {
          group {
            contacts {
              phone
            }
          }
        }
      }
    GQL;

    $variables = ['groupId' => $groupId];
    $response = $this->query($query, $variables);

    if (empty($response['data']['group']['group']['contacts'])) {
      return [];
    }

    $phones = [];
    foreach ($response['data']['group']['group']['contacts'] as $contact) {
      if (!empty($contact['phone'])) {
        $normalized = preg_replace('/\D+/', '', $contact['phone']);
        if ($normalized) {
          $phones[] = $normalized;
        }
      }
    }

    return array_unique($phones);
  }

  /**
   *
   */
  public function getContactIdByPhone($phone) {
    $query = <<<'GQL'
      query GetContactByPhone($phone: String!) {
        contacts(filter: { phone: $phone }) {
          id
          name
          phone
        }
      }
    GQL;

    $variables = ['phone' => $phone];
    $response = $this->query($query, $variables);

    return $response['data']['contacts'][0]['id'] ?? NULL;
  }

  /**
   * Updates a contact's name in Glific.
   *
   * @param string $contactId
   *   The Glific contact ID.
   * @param string $name
   *   The new name for the contact.
   *
   * @return string|null The updated contact ID on success, or null on failure.
   */
  public function updateContact($contactId, $name) {
    $query = '
      mutation($id: ID!, $input: ContactInput!) {
        updateContact(id: $id, input: $input) {
          contact {
            id
            name
            phone
          }
          errors {
            key
            message
          }
        }
      }
    ';
    $variables = [
      'id' => $contactId,
      'input' => [
        'name' => $name,
      ],
    ];
    $response = $this->query($query, $variables);

    return $response['data']['updateContact']['contact']['id'];
  }

  /**
   * Gets a contact by ID from Glific.
   *
   * @param string $contactId
   *   The Glific contact ID.
   *
   * @return array The contact data (id, name, phone) or an empty array on failure.
   */
  public function getContactById($contactId) {
    $query = <<<'GQL'
      query GetContact($id: ID!) {
        contact(id: $id) {
          contact {
            id
            name
            phone
          }
          errors {
            key
            message
          }
        }
      }
    GQL;
    $variables = ['id' => $contactId];
    $response = $this->query($query, $variables);

    return $response['data']['contact']['contact'] ?? [];
  }

  /**
   * Uploads a media message (e.g., PDF) to Glific.
   *
   * @param string $url
   *   Public URL of the media file.
   * @param string|null $sourceUrl
   *   Optional source URL (defaults to $url).
   *
   * @return array|null
   *   Returns messageMedia { id, url } or null on failure.
   */
  public function createMessageMedia($url, $sourceUrl = NULL) {
    $query = '
      mutation($input: MessageMediaInput!) {
        createMessageMedia(input:$input) {
          messageMedia {
            id
            url
          }
          errors {
            key
            message
          }
        }
      }
    ';

    $variables = [
      'input' => [
        "caption" => "receipt",
        'url' => $url,
        'source_url' => $sourceUrl ?? $url,
      ],
    ];

    $response = $this->query($query, $variables);

    if (!empty($response['data']['createMessageMedia']['errors'])) {
      \Civi::log()->error("Glific createMessageMedia error: " . self::hideNumbers(json_encode($response['data']['createMessageMedia']['errors'])));
      $this->addErrors($response['data']['createMessageMedia']['errors'], 'createMessageMedia');
      return NULL;
    }

    return $response['data']['createMessageMedia']['messageMedia'] ?? NULL;
  }

  /**
   * Sends a message via Glific using template + media.
   *
   * @param string $receiverId
   *   The Glific contact ID (receiver).
   * @param string $mediaId
   *   The uploaded media ID from Glific.
   * @param int $templateId
   *   The approved template ID in Glific.
   * @param array $params
   *   Parameters for the template (e.g., contact name, invoice number).
   *
   * @return array|null
   *   Message response from Glific or null on failure.
   */
  public function sendMessage($receiverId, $mediaId, $templateId, array $params = []) {
    $query = '
      mutation CreateAndSendMessage($input: MessageInput!) {
        createAndSendMessage(input: $input) {
          message {
            id
            templateId
          }
          errors {
            key
            message
          }
        }
      }
    ';

    $variables = [
      'input' => [
        'body' => "",
        'senderId' => 1,
        'receiverId' => (string) $receiverId,
        'flow' => 'OUTBOUND',
        'type' => 'DOCUMENT',
        'mediaId' => (string) $mediaId,
        'isHsm' => true,
        'templateId' => (int) $templateId,
        'params' => array_values($params),
      ],
    ];

    $response = $this->query($query, $variables);

    if (!empty($response['data']['createAndSendMessage']['errors'])) {
      \Civi::log()->error("Glific sendMessage error: " . self::hideNumbers(json_encode($response['data']['createAndSendMessage']['errors'])));
      $this->addErrors($response['data']['createAndSendMessage']['errors'], 'createAndSendMessage');
      return NULL;
    }

    return $response['data']['createAndSendMessage']['message'] ?? NULL;
  }

}

}