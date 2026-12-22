<?php

namespace Civi\WhatsApp;

/**
 * What became of one WhatsApp message: sent (Glific accepted it), a dry run
 * (held back by test mode), or failed, with why.
 */
final class SendResult {

  /**
   * The person had no phone number.
   */
  const NO_PHONE = 'no_phone';

  /**
   * Glific (WhatsApp) refused the phone number as invalid.
   */
  const INVALID_PHONE = 'invalid_phone';

  /**
   * Glific did not accept the message; glificMessage says why.
   */
  const GLIFIC_REJECTED = 'glific_rejected';

  /**
   * The final send got no clear answer (a timeout, a dropped connection, an
   * error from Glific's server), so the message may have gone; glificMessage
   * says what happened.
   */
  const UNCONFIRMED = 'unconfirmed';

  private function __construct(
    public readonly bool $sent,
    public readonly bool $dryRun,
    public readonly ?string $failure,
    public readonly ?string $glificMessage,
    public readonly ?string $messageId,
  ) {}

  /**
   * Glific accepted the message.
   */
  public static function sent(string $messageId): self {
    return new self(TRUE, FALSE, NULL, NULL, $messageId);
  }

  /**
   * Not sent, on purpose: the site sends only to the numbers set for testing.
   */
  public static function dryRun(): self {
    return new self(FALSE, TRUE, NULL, NULL, NULL);
  }

  /**
   * Meant to go and didn't.
   *
   * @param string $failure
   *   One of NO_PHONE, INVALID_PHONE, GLIFIC_REJECTED, UNCONFIRMED.
   * @param string|null $glificMessage
   *   Glific's own words, when it gave any.
   */
  public static function failed(string $failure, ?string $glificMessage = NULL): self {
    return new self(FALSE, FALSE, $failure, $glificMessage, NULL);
  }

}
