<?php

namespace Civi\Api4\Action\WhatsAppReceipt;

use Civi\Api4\Generic\AbstractAction;
use Civi\Api4\Generic\Result;
use Civi\WhatsAppReceipt\BulkRun;
use Civi\WhatsAppReceipt\ReceiptRules;
use Civi\WhatsAppReceipt\ReceiptSender;
use Civi\WhatsAppReceipt\Result as ReceiptResult;

/**
 * Which of these contributions would be sent, skipped or fail, by the bulk rules.
 *
 * For the confirmation before a bulk send. Calls no one and changes nothing.
 * Each row: id, result ('send' or a result code), outcome ('send', 'skipped' or
 * 'failed'), and reason_text, the reason in the words the dialog shows (empty
 * for 'send'). A contribution that no longer exists is an error. A selection
 * too large for one run is refused, as the start refuses it.
 */
class Check extends AbstractAction {

  /**
   * The selected contributions.
   *
   * @var array
   * @required
   */
  protected $contributionIds = [];

  /**
   *
   */
  public function _run(Result $result) {
    $ids = array_values(array_unique(array_map('intval', $this->contributionIds)));
    // Refused here as the start would refuse it, before reading thousands of rows.
    BulkRun::refuseIfTooMany($ids);
    $rows = ReceiptRules::load($ids);
    foreach ($ids as $id) {
      $code = isset($rows[$id]) ? ReceiptRules::evaluate($rows[$id], ReceiptSender::BULK) : ReceiptResult::ERROR;
      $result[] = [
        'id' => $id,
        'result' => $code ?? 'send',
        'outcome' => $code === NULL ? 'send' : ReceiptResult::outcome($code),
        'reason_text' => $code === NULL ? '' : ReceiptResult::text($code),
      ];
    }
  }

}
