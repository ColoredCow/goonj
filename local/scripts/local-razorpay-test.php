<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Local copies only: when local/.env holds Razorpay TEST keys, makes a Razorpay
 * processor in test mode and points every contribution page at it, so a donor
 * goes through Razorpay's test checkout as on production. Without keys, pages
 * keep the Dummy processor. Run by local/setup.sh and bin/local-razorpay-notify:
 *   cv scr local/scripts/local-razorpay-test.php
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}
$keyId = trim((string) getenv('RAZORPAY_TEST_KEY_ID'));
$secret = trim((string) getenv('RAZORPAY_TEST_KEY_SECRET'));
if ($keyId === '' || $secret === '') {
  echo "Razorpay: no test keys in local/.env, donations use the Dummy processor\n";
  return;
}
if (!str_starts_with($keyId, 'rzp_test_')) {
  throw new Exception('Razorpay: local copies take test keys only (rzp_test_...).');
}

$existing = \Civi\Api4\PaymentProcessor::get(FALSE)->addWhere('name', '=', 'Razorpay_test')->addWhere('is_test', '=', FALSE)->execute()->first();
// The notification secret is this copy's own: bin/local-razorpay-notify signs with it.
$signature = $existing['signature'] ?? bin2hex(random_bytes(16));
$processorId = civicrm_api4('PaymentProcessor', 'save', [
  'records' => [[
    'name' => 'Razorpay_test',
    'title' => 'Razorpay (test mode)',
    'payment_processor_type_id:name' => 'Razorpay',
    'is_test' => FALSE,
    'is_active' => TRUE,
    'domain_id' => CRM_Core_Config::domainID(),
    'user_name' => $keyId,
    'password' => $secret,
    'signature' => $signature,
  ]],
  'match' => ['name', 'is_test'],
  'checkPermissions' => FALSE,
])->first()['id'];

\Civi\Api4\ContributionPage::update(FALSE)->addWhere('id', '>', 0)->addValue('payment_processor', [$processorId])->execute();
echo "Razorpay: test mode, processor $processorId, on every contribution page\n";
