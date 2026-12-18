<?php

namespace Civi;

use Civi\Api4\Contribution;
use Civi\Core\Service\AutoSubscriber;
use Civi\WhatsAppReceipt\ReceiptSender;
use Civi\WhatsAppReceipt\Result;
use CRM_Civiglific_ExtensionUtil as E;

/**
 * The WhatsApp receipt from the contribution form: ticking "Send Receipt via
 * WhatsApp" and saving sends it.
 */
class MonetaryReceiptService extends AutoSubscriber {

  /**
   *
   */
  public static function getSubscribedEvents() {
    return [
      '&hook_civicrm_post' => [
        'triggerMonetaryEmail',
      ],
    ];
  }

  /**
   * Send the contribution's receipt on WhatsApp when its form asks for it.
   *
   * The sending itself, and its rules, are ReceiptSender's (single-send mode).
   * When it fails, the person who saved the contribution is told why.
   */
  public static function triggerMonetaryEmail($op, $entity, $id, $objectRef = NULL) {
    static $processed = [];
    if ($entity !== 'Contribution' || !$objectRef->id) {
      return;
    }

    // This request is already sending this receipt (making its PDF saves the
    // contribution): don't send it a second time.
    if (ReceiptSender::isHandling((int) $objectRef->id)) {
      return;
    }

    // Prevent infinite loop.
    if (in_array($objectRef->id, $processed)) {
      return;
    }
    $processed[] = $objectRef->id;

    try {
      $contributionId = (int) $objectRef->id;

      $contributionData = Contribution::get(FALSE)
        ->addSelect('Contribution_Details.Send_Receipt_via_WhatsApp:name', 'Contribution_Details.Is_WhatsApp_Message_Send')
        ->addWhere('id', '=', $contributionId)
        ->execute()->first();

      $isSendReceiptViaWhatsApp = $contributionData['Contribution_Details.Send_Receipt_via_WhatsApp:name'] ?? NULL;
      $isWhatsaApppMessageSent = $contributionData['Contribution_Details.Is_WhatsApp_Message_Send'] ?? NULL;

      if ($isSendReceiptViaWhatsApp == NULL) {
        return;
      }

      if ($isWhatsaApppMessageSent == TRUE) {
        return;
      }

      $row = ReceiptSender::send($contributionId, ReceiptSender::SINGLE);

      // A contribution with no receipt number (not Completed, or imported from
      // Razorpay) has never been sent, nor reported; that stays as it was.
      if ($row['outcome'] === 'failed' && $row['reason'] !== Result::NO_RECEIPT_NUMBER) {
        \CRM_Core_Session::setStatus(Result::singleSendMessage($row), E::ts('WhatsApp receipt not sent'), 'error');
      }

      return $row;
    }
    catch (\Throwable $e) {
      \Civi::log()->error("[MonetaryReceiptService] Exception: " . $e->getMessage(), ['exception' => $e]);

      return NULL;
    }
  }

}
