<?php

namespace Civi\WhatsApp;

use CRM\Civiglific\GlificClient;

/**
 * Sends a document (for example a PDF) on WhatsApp through Glific, with an
 * approved template, and says whether Glific accepted it or why not.
 *
 * It knows nothing about what the document is: receipts, posters or anything
 * else bring their own document, template and template values.
 *
 * Test mode: when CIVICRM_GLIFIC_SEND_ONLY_TO is defined (in
 * civicrm.settings.php), only the numbers it lists, comma-separated, are sent
 * to; an empty value sends to no one. Any other number is a dry run, and Glific
 * is not called for it at all. Production leaves it undefined.
 */
class WhatsAppSender {

  /**
   * @var \CRM\Civiglific\GlificClient
   */
  protected $client;

  public function __construct(?GlificClient $client = NULL) {
    $this->client = $client ?? new GlificClient();
  }

  /**
   * A phone number as Glific expects it: digits only, with 91 added to ten digits.
   *
   * @return string|null
   *   NULL when there is no number.
   */
  public static function normalisePhone(?string $phone): ?string {
    $digits = preg_replace('/\D/', '', (string) $phone);
    if ($digits === '') {
      return NULL;
    }
    return strlen($digits) === 10 ? '91' . $digits : $digits;
  }

  /**
   * The numbers this site may send to, when it is in test mode.
   *
   * @return array|null
   *   NULL when CIVICRM_GLIFIC_SEND_ONLY_TO isn't defined (send to everyone);
   *   otherwise its numbers, normalised (an empty list sends to no one).
   */
  public static function sendOnlyTo(): ?array {
    if (!defined('CIVICRM_GLIFIC_SEND_ONLY_TO')) {
      return NULL;
    }
    $numbers = array_map([self::class, 'normalisePhone'], explode(',', (string) CIVICRM_GLIFIC_SEND_ONLY_TO));
    return array_values(array_unique(array_filter($numbers)));
  }

  /**
   * Send a document to a phone number with a WhatsApp template.
   *
   * Finds the person in Glific by phone, or creates and opts them in, uploads
   * the document and sends the template with it.
   *
   * @param string|null $phone
   *   The number as stored; normalised here.
   * @param string $contactName
   *   The name Glific gets for a person it doesn't know yet.
   * @param string $documentUrl
   *   A public address Glific downloads the document from.
   * @param int $templateId
   *   The approved template in Glific.
   * @param array $params
   *   The template's values, in order.
   */
  public function sendDocument(?string $phone, string $contactName, string $documentUrl, int $templateId, array $params): SendResult {
    $phone = self::normalisePhone($phone);
    if ($phone === NULL) {
      return SendResult::failed(SendResult::NO_PHONE);
    }

    $sendOnlyTo = self::sendOnlyTo();
    if ($sendOnlyTo !== NULL && !in_array($phone, $sendOnlyTo, TRUE)) {
      \Civi::log()->info('[WhatsApp] test mode: not sent to ' . substr($phone, -4));
      return SendResult::dryRun();
    }

    $glificContactId = $this->client->getContactIdByPhone($phone);
    if (!$glificContactId) {
      // A lookup that failed isn't "no such contact": creating the contact
      // would then be refused as "phone already taken" for a good number.
      $lookupErrors = $this->client->getLastErrors();
      if ($lookupErrors) {
        return SendResult::failed(SendResult::GLIFIC_REJECTED, $this->join($lookupErrors));
      }
      $glificContactId = $this->client->createContact($contactName, $phone);
      $errors = $this->client->getLastErrors();
      if (in_array('phone', array_column($errors, 'key'), TRUE)) {
        return SendResult::failed(SendResult::INVALID_PHONE, $this->words($errors));
      }
      if (!$glificContactId) {
        return SendResult::failed(SendResult::GLIFIC_REJECTED, $this->join($errors));
      }
      // Opt in a new contact straight away, as Glific needs before a template
      // message. If that fails, it is logged and the new contact is used as is.
      $optinId = $this->client->optinContact($phone, $contactName);
      if ($optinId) {
        $glificContactId = $optinId;
      }
    }

    $media = $this->client->createMessageMedia($documentUrl);
    if (empty($media['id'])) {
      return SendResult::failed(SendResult::GLIFIC_REJECTED, $this->join($this->client->getLastErrors()));
    }

    $message = $this->client->sendMessage($glificContactId, $media['id'], $templateId, $params);
    if (empty($message['id'])) {
      // No clear answer to the send itself: Glific may have sent it.
      $errors = $this->client->getLastErrors();
      $failure = in_array(GlificClient::NO_ANSWER, array_column($errors, 'key'), TRUE) ? SendResult::UNCONFIRMED : SendResult::GLIFIC_REJECTED;
      return SendResult::failed($failure, $this->join($errors));
    }

    \Civi::log()->info('[WhatsApp] message sent via Glific', [
      'message_id' => $message['id'],
      'template_id' => $message['templateId'] ?? $templateId,
    ]);
    return SendResult::sent((string) $message['id']);
  }

  /**
   * Glific's messages, joined with "; ".
   */
  protected function join(array $errors): string {
    return $this->words($errors) ?? 'Glific gave no reason';
  }

  /**
   * Glific's messages, joined with "; ", or NULL if it gave none.
   */
  protected function words(array $errors): ?string {
    $messages = array_filter(array_map('trim', array_column($errors, 'message')));
    return $messages ? implode('; ', $messages) : NULL;
  }

}
