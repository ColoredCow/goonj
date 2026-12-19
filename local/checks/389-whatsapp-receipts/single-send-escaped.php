<?php
// user: ho_account
/**
 * The single send's pop-up is shown as HTML, so the donor's name and Glific's
 * words in it are escaped: a name typed on an online donation form can't run in
 * the browser of the staff member who saves the contribution.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\Result;

$name = '<img src=x onerror=alert(1)> Test';
$glific = '<script>alert(2)</script>';
foreach ([Result::NO_PHONE, Result::INVALID_PHONE, Result::GLIFIC_REJECTED, Result::NOT_RECORDED, Result::UNCONFIRMED, Result::ERROR] as $code) {
  $text = Result::singleSendMessage([
    'reason' => $code,
    'invoice_number' => 'LOCAL/<b>1</b>',
    'display_name' => $name,
    'detail' => $glific,
    'reason_text' => Result::text($code, $glific),
  ]);
  check(!str_contains($text, '<'), "$code: no HTML tag in the message, got " . check_export($text));
}

// A donor whose name has HTML in it, saved with no phone number.
$donor = \Civi\Api4\Contact::create(FALSE)
  ->addValue('contact_type', 'Individual')
  ->addValue('first_name', '<img src=x onerror=alert(1)>')
  ->addValue('last_name', 'Test')
  ->execute()->first()['id'];
check_fixtures()->contacts[] = $donor;
CRM_Core_Session::singleton()->getStatus(TRUE);
fixture_contribution($donor, [], TRUE);
$statuses = array_values(array_filter(CRM_Core_Session::singleton()->getStatus(TRUE) ?: [], fn($s) => ($s['title'] ?? '') === 'WhatsApp receipt not sent'));
check_same(1, count($statuses), 'single send: one "WhatsApp receipt not sent" message');
check(!str_contains($statuses[0]['text'], '<img'), 'single send: the name is not HTML in the message, got ' . check_export($statuses[0]['text']));
check(str_contains($statuses[0]['text'], 'Add a phone number to &lt;img src=x onerror=alert(1)&gt; Test,'), 'single send: the name is shown as typed, got ' . check_export($statuses[0]['text']));
