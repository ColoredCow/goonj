<?php
// user: ho_account
/**
 * A queue item run twice (its lease ran out while it was still running) sends one
 * message, and the run keeps one result for it: sent.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

$id = fixture_contribution(fixture_donor('9000038915'));
$jobId = \Civi\Api4\WhatsAppReceipt::start()->setContributionIds([$id])->execute()->single()['user_job_id'];
fixture_run_cleanup($jobId);
$off = stub_offset();
$ctx = new CRM_Queue_TaskContext();
check(BulkRun::runItem($ctx, $jobId, $id), 'first run of the item');
check(BulkRun::runItem($ctx, $jobId, $id), 'second run of the item');
check_same(1, count(stub_graphql_calls_since($off, 'createAndSendMessage')), 'one message');
$results = BulkRun::results($jobId);
check_same([$id => 'sent'], $results, 'one result, sent');
