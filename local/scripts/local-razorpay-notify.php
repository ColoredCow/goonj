<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: Razorpay can't reach this machine, so this asks Razorpay's
 * test API for the payments captured in the last two days and delivers each to
 * the copy as the `payment.captured` notification Razorpay sends production,
 * signed with the processor's notification secret. Each payment is delivered once.
 * Run by bin/local-razorpay-notify.
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
$processor = \Civi\Api4\PaymentProcessor::get(FALSE)->addWhere('name', '=', 'Razorpay_test')->addWhere('is_test', '=', FALSE)->execute()->first();
if (!$processor || !str_starts_with($processor['user_name'], 'rzp_test_')) {
  echo "Razorpay: not in test mode on this copy (see local/env.example)\n";
  return;
}
require_once dirname(__DIR__, 2) . '/wp-content/civi-extensions/civirazorpay/lib/razorpay/Razorpay.php';
$api = new \Razorpay\Api\Api($processor['user_name'], $processor['password']);

$done = Civi::paths()->getPath('[civicrm.files]/razorpay-test-notified.txt');
$sent = is_file($done) ? file($done, FILE_IGNORE_NEW_LINES) : [];
$payments = $api->payment->all(['from' => time() - 2 * 86400, 'count' => 100])->toArray()['items'] ?? [];
$url = 'http://localhost/?civiwp=CiviCRM&q=civicrm/payment/ipn/' . $processor['id'] . '&processor_id=' . $processor['id'];
$delivered = 0;
foreach (array_reverse($payments) as $payment) {
  if ($payment['status'] !== 'captured' || in_array($payment['id'], $sent, TRUE)) {
    continue;
  }
  $body = json_encode([
    'entity' => 'event',
    'account_id' => 'local',
    'event' => 'payment.captured',
    'contains' => ['payment'],
    'payload' => ['payment' => ['entity' => $payment]],
    'created_at' => time(),
  ]);
  $curl = curl_init($url);
  curl_setopt_array($curl, [
    CURLOPT_POST => TRUE,
    CURLOPT_POSTFIELDS => $body,
    CURLOPT_RETURNTRANSFER => TRUE,
    CURLOPT_HTTPHEADER => [
      'Host: localhost:8080',
      'Content-Type: application/json',
      'X-Razorpay-Signature: ' . hash_hmac('sha256', $body, $processor['signature']),
    ],
  ]);
  curl_exec($curl);
  $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
  echo "  {$payment['id']} (order {$payment['order_id']}, ₹" . ($payment['amount'] / 100) . "): HTTP $status\n";
  if ($status < 300) {
    file_put_contents($done, $payment['id'] . "\n", FILE_APPEND);
    $delivered++;
  }
}
echo "Razorpay: $delivered payment notification(s) delivered\n";
