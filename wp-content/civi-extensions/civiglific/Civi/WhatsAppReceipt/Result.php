<?php

namespace Civi\WhatsAppReceipt;

/**
 * What became of one WhatsApp receipt, and the words for it.
 *
 * Every result code, its outcome (sent, skipped or failed) and the reason shown
 * in the summary, the log and the single send's pop-up are here and nowhere else.
 */
class Result {

  const SENT = 'sent';
  const NOT_RECORDED = 'not_recorded';
  const NOT_COMPLETED = 'not_completed';
  const ALREADY_SENT = 'already_sent';
  const HAS_EMAIL = 'has_email';
  const NO_PHONE = 'no_phone';
  const INVALID_PHONE = 'invalid_phone';
  const GLIFIC_REJECTED = 'glific_rejected';
  const UNCONFIRMED = 'unconfirmed';
  const NO_RECEIPT_NUMBER = 'no_receipt_number';
  const BUSY = 'busy';
  const ERROR = 'error';
  const NOT_REACHED = 'not_reached';

  /**
   * Skipped: never meant to go, so nothing needs doing.
   */
  const SKIPPED = [self::NOT_COMPLETED, self::ALREADY_SENT, self::HAS_EMAIL];

  /**
   * Whether a result is sent, skipped or failed (meant to go and didn't).
   *
   * @return string
   *   'sent', 'skipped' or 'failed'.
   */
  public static function outcome(string $code): string {
    if ($code === self::SENT) {
      return 'sent';
    }
    return in_array($code, self::SKIPPED, TRUE) ? 'skipped' : 'failed';
  }

  /**
   * The reason shown for a result.
   *
   * @param string $code
   *   A result code.
   * @param string|null $detail
   *   Glific's words (glific_rejected, invalid_phone), or the error's
   *   (unconfirmed, error).
   */
  public static function text(string $code, ?string $detail = NULL): string {
    switch ($code) {
      case self::SENT:
        return '';

      case self::NOT_RECORDED:
        return \CRM_Civiglific_ExtensionUtil::ts("Sent on WhatsApp, but the CRM could not record it as sent. Don't send it again: set Is WhatsApp Message Send to Yes on this contribution");

      case self::NOT_COMPLETED:
        return \CRM_Civiglific_ExtensionUtil::ts('Contribution is not Completed');

      case self::ALREADY_SENT:
        return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt already sent');

      case self::HAS_EMAIL:
        return \CRM_Civiglific_ExtensionUtil::ts('Contact has an email address (the receipt goes by email instead)');

      case self::NO_PHONE:
        return \CRM_Civiglific_ExtensionUtil::ts('No phone number on the contact');

      case self::INVALID_PHONE:
        // Glific's own words when it gave any, else the CRM's.
        if (trim((string) $detail) !== '') {
          return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp (Glific) did not accept the phone number: %1', [1 => $detail]);
        }
        return \CRM_Civiglific_ExtensionUtil::ts('Phone number rejected by WhatsApp as invalid');

      case self::GLIFIC_REJECTED:
        return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp (Glific) did not accept the message: %1', [1 => (string) $detail]);

      case self::UNCONFIRMED:
        // Glific may have sent it: the answer to the send broke off or was an
        // error from Glific's server, not a refusal.
        if (trim((string) $detail) !== '') {
          return \CRM_Civiglific_ExtensionUtil::ts('The send to Glific broke off before Glific confirmed it (%1). It may still have reached the donor, so check before you send it again', [1 => $detail]);
        }
        return \CRM_Civiglific_ExtensionUtil::ts('The send to Glific broke off before Glific confirmed it. It may still have reached the donor, so check before you send it again');

      case self::NO_RECEIPT_NUMBER:
        return \CRM_Civiglific_ExtensionUtil::ts('The contribution has no receipt number');

      case self::BUSY:
        return \CRM_Civiglific_ExtensionUtil::ts('This receipt is being sent by someone else right now. Run the action again to check it');

      case self::ERROR:
        return \CRM_Civiglific_ExtensionUtil::ts('The CRM could not send this receipt: %1', [1 => (string) $detail]);

      case self::NOT_REACHED:
        return \CRM_Civiglific_ExtensionUtil::ts('The CRM stopped before it could record this receipt as sent. It may still have reached the donor, so check before you send it again');
    }
    throw new \InvalidArgumentException("Unknown WhatsApp receipt result: $code");
  }

  /**
   * The pop-up's title after a single send from the contribution form failed.
   *
   * @param array $row
   *   A row from ReceiptSender::send().
   */
  public static function singleSendTitle(array $row): string {
    switch ($row['reason']) {
      case self::NOT_RECORDED:
        return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt sent, not recorded');

      case self::UNCONFIRMED:
        return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt may have been sent');

      default:
        return \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt not sent');
    }
  }

  /**
   * The pop-up message after a single send from the contribution form failed.
   *
   * CiviCRM shows the pop-up as HTML, so the donor's name, the receipt number
   * and Glific's words are escaped: a name typed on an online donation form
   * mustn't run in the browser of the staff member who saves the contribution.
   *
   * @param array $row
   *   A row from ReceiptSender::send().
   */
  public static function singleSendMessage(array $row): string {
    $receiptNo = self::html($row['invoice_number'] ?? '');
    $name = self::html($row['display_name'] ?? '');
    $detail = $row['detail'] ?? NULL;
    switch ($row['reason']) {
      case self::NO_PHONE:
        return \CRM_Civiglific_ExtensionUtil::ts("The receipt %1 wasn't sent on WhatsApp: No phone number on the contact. Add a phone number to %2, then save this contribution again to send it.", [1 => $receiptNo, 2 => $name]);

      case self::INVALID_PHONE:
        return \CRM_Civiglific_ExtensionUtil::ts("The receipt %1 wasn't sent on WhatsApp: %3. Correct the phone number of %2, then save this contribution again to send it.", [1 => $receiptNo, 2 => $name, 3 => self::html(self::text(self::INVALID_PHONE, $detail))]);

      case self::NOT_RECORDED:
        return \CRM_Civiglific_ExtensionUtil::ts("The receipt %1 was sent on WhatsApp, but the CRM could not record it as sent. Don't send it again: set Is WhatsApp Message Send to Yes on this contribution.", [1 => $receiptNo]);

      case self::UNCONFIRMED:
        return \CRM_Civiglific_ExtensionUtil::ts('The send of receipt %1 to Glific broke off before Glific confirmed it (%2), so it may still have reached the donor. Check before you save this contribution again, because saving sends it again. If it reached them, set Is WhatsApp Message Send to Yes.', [1 => $receiptNo, 2 => self::html($detail ?? '')]);

      default:
        return \CRM_Civiglific_ExtensionUtil::ts("The receipt %1 wasn't sent on WhatsApp: %2. Save this contribution again to try again.", [1 => $receiptNo, 2 => self::html($row['reason_text'] ?? self::text($row['reason'], $detail))]);
    }
  }

  /**
   * Text made safe to show as HTML. An entity already in it (a name saved
   * through APIv3 has its < and > encoded) is kept, not encoded twice.
   */
  private static function html($text): string {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8', FALSE);
  }

}
