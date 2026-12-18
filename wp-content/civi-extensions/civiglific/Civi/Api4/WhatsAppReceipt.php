<?php

namespace Civi\Api4;

use Civi\WhatsAppReceipt\ReceiptAccess;

/**
 * Sending contribution receipts on WhatsApp in bulk.
 *
 * Only for those with the permission "send whatsapp receipts in bulk"
 * (Civi\WhatsAppReceipt\ReceiptAccess).
 *
 * @searchable none
 */
class WhatsAppReceipt extends Generic\AbstractEntity {

  /**
   * Which of these contributions would be sent, skipped or fail, by the bulk rules.
   *
   * @param bool $checkPermissions
   * @return Action\WhatsAppReceipt\Check
   */
  public static function check($checkPermissions = TRUE) {
    return (new Action\WhatsAppReceipt\Check(static::getEntityName(), __FUNCTION__))
      ->setCheckPermissions($checkPermissions);
  }

  /**
   * @param bool $checkPermissions
   * @return Generic\BasicGetFieldsAction
   */
  public static function getFields($checkPermissions = TRUE) {
    return (new Generic\BasicGetFieldsAction(static::getEntityName(), __FUNCTION__, function () {
      return [];
    }))->setCheckPermissions($checkPermissions);
  }

  public static function permissions() {
    return [
      'meta' => ['access CiviCRM'],
      'default' => [ReceiptAccess::PERMISSION],
    ];
  }

}
