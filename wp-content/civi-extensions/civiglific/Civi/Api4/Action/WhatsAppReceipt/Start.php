<?php

namespace Civi\Api4\Action\WhatsAppReceipt;

use Civi\Api4\Generic\AbstractAction;
use Civi\Api4\Generic\Result;
use Civi\WhatsAppReceipt\BulkRun;

/**
 * Starts sending receipts for these contributions in the background.
 *
 * One row: user_job_id, and url, the run's page. Every selected contribution
 * goes in the run; each is checked again just before its receipt is sent.
 */
class Start extends AbstractAction {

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
    $result[] = BulkRun::start($this->contributionIds);
  }

}
