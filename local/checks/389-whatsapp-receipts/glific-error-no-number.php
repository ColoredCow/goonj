<?php
// user: ho_account
/**
 * Glific's error text can quote the donor's phone number. The number is left
 * out of what is kept: the result (and so a run's record), the reason shown,
 * and CiviCRM's log. The rest of Glific's words stay.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;
use CRM\Civiglific\GlificClient;

$quoted = fixture_contribution(fixture_donor('9000038995'));
$row = ReceiptSender::send($quoted, ReceiptSender::BULK);
check_same('glific_rejected', $row['reason'], 'number quoted: reason');
check_same("Contact [number] can't receive this message (stand-in)", $row['detail'], 'number quoted: left out of the detail');
check(!str_contains($row['reason_text'], '9000038995'), 'number quoted: left out of the reason text');
check(civicrm_log_contains("[WhatsAppReceipt] contribution $quoted glific_rejected"), 'number quoted: the failure is logged');
check(!civicrm_log_contains('9000038995'), 'number quoted: not in CiviCRM\'s log');

foreach ([
  '+91 98765 43210' => '[number]',
  '919876543210' => '[number]',
  'phone 98765-43210 is invalid' => 'phone [number] is invalid',
  'HTTP 500 after 30 s' => 'HTTP 500 after 30 s',
  'contact 12345 not found' => 'contact 12345 not found',
] as $text => $expected) {
  check_same($expected, GlificClient::hideNumbers($text), "hideNumbers \"$text\"");
}
check_same(NULL, GlificClient::hideNumbers(NULL), 'hideNumbers NULL');
