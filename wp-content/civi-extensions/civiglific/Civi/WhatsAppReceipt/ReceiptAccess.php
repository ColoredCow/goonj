<?php

namespace Civi\WhatsAppReceipt;

use Civi\Core\Event\GenericHookEvent;
use Civi\Core\Service\AutoSubscriber;
use Civi\WhatsApp\WhatsAppSender;

/**
 * Who may send WhatsApp receipts in bulk, and from which searches.
 *
 * Everything that offers the bulk send asks for one permission, PERMISSION: the
 * action on the searches, the API, the run's page and the menu entries. Only the
 * roles in ROLES are granted it, here and nowhere else. WordPress administrators
 * pass every CiviCRM permission check, so they have it too.
 */
class ReceiptAccess extends AutoSubscriber {

  const PERMISSION = 'send whatsapp receipts in bulk';

  /**
   * The WordPress roles that may send in bulk: HO Account and CiviCRM Admin.
   */
  const ROLES = ['ho_account', 'civicrm_admin'];

  /**
   * The saved searches that offer the action.
   */
  const SEARCHES = [
    'Contributions_Summary_Report',
    'Cash_Cheque_Contributions_Summary_Report',
    'Contributions_whose_contacts_have_no_email',
  ];

  /**
   * The action's name in SearchKit.
   */
  const TASK = 'whatsapp_receipt';

  /**
   *
   */
  public static function getSubscribedEvents() {
    return [
      '&hook_civicrm_permission' => 'declarePermission',
      '&hook_civicrm_permission_check' => 'grantToRoles',
      'hook_civicrm_searchKitTasks' => 'addTask',
    ];
  }

  /**
   * Declares PERMISSION.
   */
  public static function declarePermission(&$permissions): void {
    $permissions[self::PERMISSION] = [
      'label' => \CRM_Civiglific_ExtensionUtil::ts('CiviCRM: send WhatsApp receipts in bulk'),
      'description' => \CRM_Civiglific_ExtensionUtil::ts('Send contribution receipts on WhatsApp from a search, and see the runs. Granted to HO Account and CiviCRM Admin in code.'),
    ];
  }

  /**
   * Grants PERMISSION to the roles in ROLES.
   */
  public static function grantToRoles($permission, &$granted, $contactId): void {
    if ($permission !== self::PERMISSION || $granted) {
      return;
    }
    if (\CRM_Core_Permission::check([self::ROLES], $contactId)) {
      $granted = TRUE;
    }
  }

  /**
   * Offers "Send Receipt via WhatsApp" on the agreed searches to those who may use it.
   */
  public static function addTask(GenericHookEvent $event): void {
    // No search: SearchKit is collecting the Angular modules every action needs.
    $collecting = empty($event->search);
    $onSearch = !$collecting && in_array($event->search['name'] ?? NULL, self::SEARCHES, TRUE);
    if (!$collecting && !($onSearch && (!$event->checkPermissions || \CRM_Core_Permission::check(self::PERMISSION)))) {
      return;
    }
    $event->tasks['Contribution'][self::TASK] = [
      'title' => \CRM_Civiglific_ExtensionUtil::ts('Send Receipt via WhatsApp'),
      'icon' => 'fa-brands fa-whatsapp',
      'module' => 'crmWhatsAppReceipt',
      'uiDialog' => ['templateUrl' => '~/crmWhatsAppReceipt/whatsAppReceiptTask.html'],
    ];
  }

  /**
   * Settings for the action's dialog.
   */
  public static function angularSettings(): array {
    return ['testMode' => WhatsAppSender::sendOnlyTo() !== NULL];
  }

}
