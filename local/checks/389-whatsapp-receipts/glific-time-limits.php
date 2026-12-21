<?php
// user: admin
/**
 * Every Glific call the sender makes gives up after a while, the login and the
 * token renewal included, so one that hangs can't hold the background worker.
 * A run's item is reserved for longer than one receipt can take at worst, so
 * no other worker takes it while it is still being sent.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;
use Civi\WhatsAppReceipt\ReceiptSender;
use CRM\Civiglific\GlificClient;
use CRM\Civiglific\GlificHelper;

$http = GlificClient::http();
check_same(GlificClient::CONNECT_TIMEOUT, $http->getConfig('connect_timeout'), 'a time limit on connecting');
check_same(GlificClient::TIMEOUT, $http->getConfig('timeout'), 'a time limit on the whole call');
check(GlificClient::TIMEOUT > 0 && GlificClient::TIMEOUT <= 60, 'the call limit is at most a minute, got ' . GlificClient::TIMEOUT);
$client = (fn() => $this->client)->call(new GlificClient());
check_same(GlificClient::TIMEOUT, $client->getConfig('timeout'), 'the queries\' client has the limit');

// The login and the renewal (GlificHelper) make no client of their own: they
// use GlificClient::http(), the one place a client for Glific is made.
$source = fn(string $class) => file_get_contents((new ReflectionClass($class))->getFileName());
check_same(0, substr_count($source(GlificHelper::class), 'new Client('), 'login and renewal: no client made without the time limits');
check_same(1, substr_count($source(GlificClient::class), 'new Client('), 'GlificClient makes a client in one place only');
check_same(2, substr_count($source(GlificHelper::class), 'GlificClient::http()'), 'login and renewal both use the client with the time limits');

// One receipt at worst: the contribution's lock wait, then ten Glific calls
// (renewal and login, five for a new contact's message, then a renewal, login
// and retry after a 401), each at its limit, and up to a minute for the PDF.
$worst = ReceiptSender::LOCK_TIMEOUT + 10 * (GlificClient::CONNECT_TIMEOUT + GlificClient::TIMEOUT) + 60;
check(BulkRun::LEASE_SECONDS >= $worst, "a run's item is reserved for longer than one receipt can take at worst ($worst s), got " . BulkRun::LEASE_SECONDS);
