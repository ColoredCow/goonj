<?php
// user: ho_account
/**
 * In a bulk run each donor gets their own receipt: the PDF sent to each number
 * shows that donor's receipt number and name, and not the other donor's. Each
 * PDF is saved under a name that can't be guessed from the contribution: receipt_
 * and 32 random digits. Digits only, as the servers' clean-up deletes only
 * receipt_<digits>.pdf.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$donors = [
  '919000038931' => fixture_donor('9000038931'),
  '919000038932' => fixture_donor('9000038932'),
];
$ids = [];
foreach ($donors as $receiver => $donor) {
  $ids[$receiver] = fixture_contribution($donor);
}
$off = stub_offset();
$jobId = \Civi\Api4\WhatsAppReceipt::start()->setContributionIds(array_values($ids))->execute()->single()['user_job_id'];
fixture_run_cleanup($jobId);
\Civi\Api4\Queue::run(FALSE)->setQueue("whatsapp_receipt_$jobId")->setMaxRequests(-1)->execute();

$sent = stub_documents_sent_since($off);
check_same(array_map('strval', array_keys($donors)), array_map('strval', array_keys($sent)), 'a document sent to each donor');
$names = [];
foreach ($ids as $receiver => $id) {
  $url = (string) $sent[$receiver];
  $name = basename((string) parse_url($url, PHP_URL_PATH));
  check((bool) preg_match('/^receipt_[0-9]{32}\.pdf$/', $name), "the PDF's name is receipt_ and 32 random digits, got $name");
  $names[] = $name;
  $text = receipt_pdf_text($url);
  $display = \Civi\Api4\Contact::get(FALSE)->addSelect('display_name')->addWhere('id', '=', $donors[$receiver])->execute()->first()['display_name'];
  check(str_contains($text, contribution_row($id)['invoice_number']), "$receiver's PDF shows their receipt number");
  check(str_contains($text, $display), "$receiver's PDF shows their name");
  foreach ($ids as $other => $otherId) {
    if ($other !== $receiver) {
      check(!str_contains($text, contribution_row($otherId)['invoice_number']), "$receiver's PDF doesn't show $other's receipt number");
    }
  }
}
check_same(2, count(array_unique($names)), 'each PDF has its own name');
