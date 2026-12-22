<?php
// user: ho_account
/**
 * The single send, from the contribution form, sends this contribution's receipt,
 * saved under a name that can't be guessed from the contribution: receipt_ and
 * 32 random digits (digits only, for the servers' clean-up). Sending it again
 * saves a new file under a new name.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptPdf;

$donor = fixture_donor('9000038933');
$off = stub_offset();
$id = fixture_contribution($donor, [], TRUE);
$sent = stub_documents_sent_since($off);
check_same(['919000038933'], array_map('strval', array_keys($sent)), 'a document sent to the donor');
$url = (string) $sent['919000038933'];
$name = basename((string) parse_url($url, PHP_URL_PATH));
check((bool) preg_match('/^receipt_[0-9]{32}\.pdf$/', $name), "the PDF's name is receipt_ and 32 random digits, got $name");
check(str_contains(receipt_pdf_text($url), contribution_row($id)['invoice_number']), 'the PDF shows this contribution\'s receipt number');

$again = ReceiptPdf::make($id, ['contact_id' => $donor]);
check($again !== $url, 'a second PDF for the same contribution gets a new name');
check(str_contains(receipt_pdf_text($again), contribution_row($id)['invoice_number']), 'and is the same contribution\'s receipt');
