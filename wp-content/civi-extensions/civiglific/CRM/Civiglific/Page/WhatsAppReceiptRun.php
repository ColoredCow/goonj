<?php

use Civi\WhatsApp\WhatsAppSender;
use Civi\WhatsAppReceipt\BulkRun;

/**
 * A WhatsApp receipt run's page: progress while it runs, then what was sent,
 * skipped and failed. Without an id, or for a run no longer kept, the runs
 * still kept. Route civicrm/whatsapp-receipts/run (xml/Menu.xml), for those
 * with "send whatsapp receipts in bulk".
 */
class CRM_Civiglific_Page_WhatsAppReceiptRun extends CRM_Core_Page {

  /**
   *
   */
  public function run() {
    CRM_Core_Resources::singleton()->addStyleFile(\CRM_Civiglific_ExtensionUtil::LONG_NAME, 'css/whatsapp-receipt-run.css');
    $listUrl = CRM_Utils_System::url('civicrm/whatsapp-receipts/run', 'reset=1');
    $id = CRM_Utils_Request::retrieveValue('id', 'Positive');
    $run = $id ? BulkRun::summary($id) : NULL;
    $this->assign('testMode', WhatsAppSender::sendOnlyTo() !== NULL);
    $this->assign('run', $run);
    if ($run) {
      CRM_Utils_System::setTitle(\CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt run'));
      CRM_Utils_System::appendBreadCrumb([['title' => \CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt runs'), 'url' => $listUrl]]);
      $this->assign('percent', $run['total'] ? (int) floor(100 * $run['done'] / $run['total']) : 100);
      $this->assign('failedRows', array_values(array_filter($run['rows'], fn($row) => $row['outcome'] === 'failed')));
      $this->assign('skippedRows', array_values(array_filter($run['rows'], fn($row) => $row['outcome'] === 'skipped')));
    }
    else {
      CRM_Utils_System::setTitle(\CRM_Civiglific_ExtensionUtil::ts('WhatsApp receipt runs'));
      $this->assign('notKept', (bool) $id);
      $this->assign('runs', BulkRun::recentRuns());
    }
    parent::run();
  }

}
