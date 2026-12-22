<?php
// user: ho_account
/**
 * The run's page, in the redrawn screens' words: progress while it runs, the
 * summary once it ends, the list of runs, and the line for a run no longer kept.
 */
require_once dirname(__DIR__) . '/lib/check.php';

$page = 'CRM_Civiglific_Page_WhatsAppReceiptRun';
$text = fn(string $html) => preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES));
$ids = [
  fixture_contribution(fixture_donor('9000038925')),
  fixture_contribution(fixture_donor('9000038926', TRUE)),
  fixture_contribution(fixture_donor(NULL)),
];
$jobId = \Civi\Api4\WhatsAppReceipt::start()->setContributionIds($ids)->execute()->single()['user_job_id'];
fixture_run_cleanup($jobId);

$waiting = $text(render_page($page, ['id' => $jobId]));
foreach ([
  'Still sending. 0 of 3 contributions done (sent, skipped or failed). Refresh this page to update.',
  "You can close this page and keep working. Sending carries on without it, and your other tabs aren't slowed.",
  'Each skipped and failed contribution is listed here, with its reason, when sending finishes.',
  '3 contributions selected',
] as $line) {
  check(str_contains($waiting, $line), "while sending, the page says: $line");
}

\Civi\Api4\Queue::run(FALSE)->setQueue("whatsapp_receipt_$jobId")->setMaxRequests(-1)->execute();
$html = render_page($page, ['id' => $jobId]);
$done = $text($html);
foreach ([
  'Finished',
  "Sent means WhatsApp accepted the message. It doesn't confirm that the donor received or read it.",
  'Failed (1)',
  "Meant to go and didn't. Fix what the reason says, then send again. Their Is WhatsApp Message Send stays No, so they show in Contributions whose contacts have no email once the donor has a phone number.",
  'No phone number on the contact',
  'Skipped (1)',
  'Not sent in this run. Nothing to do.',
  'Contact has an email address (the receipt goes by email instead)',
] as $line) {
  check(str_contains($done, $line), "once finished, the page says: $line");
}
check(!str_contains($done, 'Still sending'), 'once finished, no progress');
check(str_contains($html, "action=view&amp;id={$ids[2]}&amp;cid="), 'the failed contribution links to its page');

$list = $text(render_page($page, []));
check(str_contains($list, 'View summary'), 'the list of runs links to each');
$gone = $text(render_page($page, ['id' => 999999999]));
check(str_contains($gone, "This run's summary is no longer kept. Summaries are kept for one week."), 'an unknown run says it is no longer kept');
