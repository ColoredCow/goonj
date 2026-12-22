<?php
// user: ho_account
/**
 * A donor with two phone numbers: the receipt goes to the primary one, the number
 * the search "Contributions whose contacts have no email" shows, for the bulk send
 * and the single send alike.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\ReceiptSender;

// The older number stops being primary when a newer one is added as primary.
$donor = fixture_donor('9000039101');
fixture_add_phone($donor, '9000039102');
$primary = \Civi\Api4\Phone::get(FALSE)
  ->addWhere('contact_id', '=', $donor)
  ->addWhere('is_primary', '=', TRUE)
  ->execute()->single()['phone'];
check_same('9000039102', $primary, 'the newer number is the primary one');
$receiver = fn(array $messages) => $messages[0]['body']['variables']['input']['receiverId'] ?? 'no message';

$off = stub_offset();
$bulk = ReceiptSender::send(fixture_contribution($donor), ReceiptSender::BULK);
check_same('sent', $bulk['reason'], 'the bulk send sends');
check_same('919000039102', $receiver(stub_graphql_calls_since($off, 'createAndSendMessage')), 'the bulk send goes to the primary phone');

$off = stub_offset();
fixture_contribution($donor, [], TRUE);
check_same('919000039102', $receiver(stub_graphql_calls_since($off, 'createAndSendMessage')), 'the single send goes to the primary phone');
