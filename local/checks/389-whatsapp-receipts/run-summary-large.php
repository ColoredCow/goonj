<?php
// user: admin
/**
 * The largest run one job can keep, every contribution failed: its page's summary
 * is ready in under a fifth of a second, as staff refresh it while a run goes.
 */
require_once dirname(__DIR__) . '/lib/check.php';
use Civi\WhatsAppReceipt\BulkRun;

$first = 9000000;
$ids = range($first, $first + BulkRun::maxContributions([$first]) - 1);
$metadata = BulkRun::newMetadata($ids);
$metadata['whatsapp_receipt']['results'] = str_repeat(BulkRun::LETTERS['no_phone'], count($ids));
$jobId = \Civi\Api4\UserJob::create(FALSE)
  ->addValue('job_type', BulkRun::JOB_TYPE)
  ->addValue('status_id:name', 'completed')
  ->addValue('metadata', $metadata)
  ->execute()->single()['id'];
fixture_run_cleanup($jobId);
// The faster of two reads, so loading the code the first time isn't counted.
$seconds = INF;
foreach ([1, 2] as $try) {
  $started = microtime(TRUE);
  $summary = BulkRun::summary($jobId);
  $seconds = min($seconds, round(microtime(TRUE) - $started, 2));
}
check_same(count($ids), $summary['counts']['failed'], 'every contribution failed');
check_same(count($ids), count($summary['rows']), 'every contribution has its row');
check_same($ids[0], $summary['rows'][0]['id'], 'in selection order');
check($seconds < 0.2, "the summary is ready in $seconds s");
