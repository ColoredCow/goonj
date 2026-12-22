<?php

namespace Civi\Api4;

use Civi\Api4\Action\WhatsAppReceipt\Check;
use Civi\Api4\Action\WhatsAppReceipt\Start;
use Civi\Api4\Generic\AbstractEntity;
use Civi\Api4\Generic\BasicGetFieldsAction;
use Civi\WhatsAppReceipt\ReceiptAccess;

/**
 * Sending contribution receipts on WhatsApp in bulk.
 *
 * Only for those with the permission "send whatsapp receipts in bulk"
 * (Civi\WhatsAppReceipt\ReceiptAccess).
 *
 * @searchable none
 */
class WhatsAppReceipt extends AbstractEntity {

  /**
   * Which of these contributions would be sent, skipped or fail, by the bulk rules.
   *
   * @param bool $checkPermissions
   *
   * @return Action\WhatsAppReceipt\Check
   */
  public static function check($checkPermissions = TRUE) {
    return (new Check(static::getEntityName(), __FUNCTION__))
      ->setCheckPermissions($checkPermissions);
  }

  /**
   * Starts sending receipts for these contributions in the background.
   *
   * @param bool $checkPermissions
   *
   * @return Action\WhatsAppReceipt\Start
   */
  public static function start($checkPermissions = TRUE) {
    return (new Start(static::getEntityName(), __FUNCTION__))
      ->setCheckPermissions($checkPermissions);
  }

  /**
   * @param bool $checkPermissions
   * @return Generic\BasicGetFieldsAction
   */
  public static function getFields($checkPermissions = TRUE) {
    return (new BasicGetFieldsAction(static::getEntityName(), __FUNCTION__, function () {
      return [];
    }))->setCheckPermissions($checkPermissions);
  }

  /**
   *
   */
  public static function permissions() {
    return [
      'meta' => ['access CiviCRM'],
      'default' => [ReceiptAccess::PERMISSION],
    ];
  }

}
