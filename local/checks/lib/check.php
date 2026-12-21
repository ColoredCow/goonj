<?php
/**
 * What every check on a local copy uses: assertions, made-up fixtures, and
 * readers for the stand-ins' calls and CiviCRM's log. Run by bin/local-run-checks;
 * see local/README.md, "Checks".
 *
 * Fixtures are made-up people only (first name a random word, last name "Test",
 * email @goonj.test, phones starting 90000). Whatever a check makes is deleted
 * when it ends, unless KEEP_FIXTURES=1.
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}

/**
 * A check that didn't hold.
 */
class CheckFailed extends Exception {}

function check(bool $ok, string $what): void {
  if (!$ok) {
    throw new CheckFailed($what);
  }
}

function check_same(mixed $expected, mixed $actual, string $what): void {
  if ($expected !== $actual) {
    throw new CheckFailed(sprintf('%s: expected %s, got %s', $what, check_export($expected), check_export($actual)));
  }
}

function check_export(mixed $value): string {
  return is_string($value) ? '"' . $value . '"' : json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * Everything this run made, deleted at shutdown.
 */
function check_fixtures(): object {
  static $made;
  if (!$made) {
    // The receipt PDFs already there, so the ones this run saves can be told apart.
    $made = (object) ['contacts' => [], 'contributions' => [], 'files' => [], 'cleanups' => [], 'receipts' => receipt_files()];
    register_shutdown_function('check_cleanup');
  }
  return $made;
}

function check_cleanup(): void {
  $made = check_fixtures();
  foreach (array_reverse($made->cleanups) as $cleanup) {
    try {
      $cleanup();
    }
    catch (Throwable $e) {
      fwrite(STDERR, 'Clean-up: ' . $e->getMessage() . "\n");
    }
  }
  if (getenv('KEEP_FIXTURES') === '1') {
    return;
  }
  try {
    if ($made->contributions) {
      check_without_post_delete_hooks();
      \Civi\Api4\Contribution::delete(FALSE)->addWhere('id', 'IN', $made->contributions)->execute();
    }
    if ($made->contacts) {
      \Civi\Api4\Contact::delete(FALSE)->setUseTrash(FALSE)->addWhere('id', 'IN', $made->contacts)->execute();
    }
  }
  catch (Throwable $e) {
    // A check whose fixtures stay behind fails, so leftovers never go unnoticed.
    fwrite(STDERR, 'Fixture clean-up failed: ' . $e->getMessage() . "\n");
    exit(1);
  }
  foreach (array_diff(receipt_files(), $made->receipts) as $file) {
    $made->files[] = $file;
  }
  foreach ($made->files as $file) {
    if (is_file($file)) {
      @unlink($file);
    }
  }
}

/**
 * Deleting a contribution runs Goonj's save hooks, and one of them
 * (CollectionCampService::generateInvoiceIdForContribution) updates the
 * contribution being deleted, which fails and stops the delete. Fixtures are
 * deleted without the hooks that run after a delete.
 */
function check_without_post_delete_hooks(): void {
  \Civi::dispatcher()->addListener('hook_civicrm_post', function ($event) {
    if (($event->getHookValues()[0] ?? NULL) === 'delete') {
      $event->stopPropagation();
    }
  }, 100000);
}

/**
 * Run something when the check ends, failed or not, even with KEEP_FIXTURES.
 */
function check_on_end(callable $cleanup): void {
  check_fixtures()->cleanups[] = $cleanup;
}

/**
 * A made-up donor: an Individual "<word> Test", with a phone if given and an
 * email <word>.<n>@goonj.test if $email.
 */
function fixture_donor(?string $phone, bool $email = FALSE): int {
  $words = ['Amber', 'Banyan', 'Cedar', 'Delta', 'Ember', 'Fern', 'Garnet', 'Harbor', 'Indigo', 'Juniper', 'Kestrel', 'Lotus', 'Maple', 'Neem', 'Orchid', 'Peepal', 'Quartz', 'Rain', 'Saffron', 'Teak', 'Umber', 'Vetiver', 'Willow', 'Yarrow', 'Zinnia'];
  $word = $words[array_rand($words)];
  $create = \Civi\Api4\Contact::create(FALSE)
    ->addValue('contact_type', 'Individual')
    ->addValue('first_name', $word)
    ->addValue('last_name', 'Test');
  if ($email) {
    $create->addValue('email_primary.email', strtolower($word) . '.' . random_int(10000, 99999) . '@goonj.test');
  }
  if ($phone !== NULL) {
    $create->addValue('phone_primary.phone', $phone);
  }
  $id = $create->execute()->first()['id'];
  check_fixtures()->contacts[] = $id;
  return $id;
}

function fixture_add_phone(int $contactId, string $phone): void {
  \Civi\Api4\Phone::create(FALSE)
    ->addValue('contact_id', $contactId)
    ->addValue('phone', $phone)
    ->addValue('location_type_id:name', 'Home')
    ->addValue('is_primary', TRUE)
    ->execute();
}

/**
 * A contribution: Completed, Donation, 500, Cash, now, not WhatsApp-sent, unless
 * $values says otherwise. A Completed one gets a receipt number from the local
 * counter, as on any save. $sendFlag ticks "Send Receipt via WhatsApp", which
 * runs the single send as the contribution is saved, as on the real form.
 */
function fixture_contribution(int $contactId, array $values = [], bool $sendFlag = FALSE): int {
  $values += [
    'contribution_status_id:name' => 'Completed',
    'financial_type_id:name' => 'Donation',
    'total_amount' => 500,
    'payment_instrument_id:name' => 'Cash',
    'receive_date' => 'now',
    'Contribution_Details.Is_WhatsApp_Message_Send' => FALSE,
  ];
  if ($sendFlag) {
    $values['Contribution_Details.Send_Receipt_via_WhatsApp:name'] = 'Send_Receipt_via_WhatsApp';
  }
  $id = \Civi\Api4\Contribution::create(FALSE)
    ->setValues($values + ['contact_id' => $contactId])
    ->execute()->first()['id'];
  check_fixtures()->contributions[] = $id;
  return $id;
}

/**
 * The stand-ins' call log, as the web container sees it.
 */
function stub_log_file(): string {
  return dirname(__DIR__, 2) . '/stubs/calls.log';
}

/**
 * Where the stand-ins' log ends now; pass it to stub_calls_since().
 */
function stub_offset(): int {
  clearstatcache(TRUE, stub_log_file());
  return is_file(stub_log_file()) ? filesize(stub_log_file()) : 0;
}

/**
 * The calls the stand-ins recorded since $offset, decoded.
 */
function stub_calls_since(int $offset): array {
  $file = stub_log_file();
  if (!is_file($file)) {
    return [];
  }
  $text = file_get_contents($file, FALSE, NULL, $offset);
  $calls = [];
  foreach (array_filter(explode("\n", (string) $text)) as $line) {
    $calls[] = json_decode($line, TRUE);
  }
  return $calls;
}

/**
 * The GraphQL calls of one operation (for example createAndSendMessage) since $offset.
 */
function stub_graphql_calls_since(int $offset, string $operation): array {
  return array_values(array_filter(stub_calls_since($offset), function ($call) use ($operation) {
    $query = is_array($call['body'] ?? NULL) ? ($call['body']['query'] ?? '') : '';
    return (bool) preg_match('/\b' . preg_quote($operation, '/') . '\s*\(/', $query);
  }));
}

/**
 * Make the Glific stand-in refuse to log in (or stop refusing). Always undone when
 * the check ends.
 */
function stub_refuse_login(bool $refuse): void {
  $flag = dirname(__DIR__, 2) . '/stubs/refuse-login';
  static $registered = FALSE;
  if (!$registered) {
    $registered = TRUE;
    check_on_end(fn() => is_file($flag) && unlink($flag));
  }
  if ($refuse) {
    touch($flag);
  }
  elseif (is_file($flag)) {
    unlink($flag);
  }
}

/**
 * CiviCRM's log files, with how long each was when this check started.
 */
function civicrm_log_sizes(): array {
  static $sizes;
  if ($sizes === NULL) {
    $sizes = [];
    foreach (glob(CRM_Core_Config::singleton()->configAndLogDir . 'CiviCRM*.log') as $file) {
      $sizes[$file] = filesize($file);
    }
  }
  return $sizes;
}

/**
 * Whether CiviCRM's log has $needle in what was written since this check started.
 */
function civicrm_log_contains(string $needle): bool {
  $before = civicrm_log_sizes();
  clearstatcache();
  foreach (glob(CRM_Core_Config::singleton()->configAndLogDir . 'CiviCRM*.log') as $file) {
    if (str_contains((string) file_get_contents($file, FALSE, NULL, $before[$file] ?? 0), $needle)) {
      return TRUE;
    }
  }
  return FALSE;
}

civicrm_log_sizes();

/**
 * Start PHP in a separate process on this copy (cv ev), with a request of its own:
 * its own static state and database connection, like a second server or a second
 * person. Its echoed output comes back from check_process_result().
 */
function check_process_start(string $php): array {
  $pipes = [];
  $proc = proc_open('cv ev ' . escapeshellarg($php), [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, rtrim(ABSPATH, '/'));
  check(is_resource($proc), 'a separate process starts');
  return ['proc' => $proc, 'pipes' => $pipes];
}

/**
 * Wait for a process from check_process_start() and return what it echoed.
 */
function check_process_result(array $process): string {
  $out = stream_get_contents($process['pipes'][1]);
  $err = stream_get_contents($process['pipes'][2]);
  $status = proc_close($process['proc']);
  if ($status !== 0) {
    $lines = array_filter(array_map('trim', explode("\n", $err ?: $out)));
    throw new CheckFailed("separate process failed ($status): " . implode(' ', array_slice($lines, 0, 3)));
  }
  return trim($out);
}

/**
 * Raw contribution columns, read straight from the database.
 */
function contribution_row(int $id): array {
  $values = \Civi\Api4\Contribution::get(FALSE)
    ->addSelect('invoice_number', 'receipt_date', 'modified_date', 'Contribution_Details.Is_WhatsApp_Message_Send', 'Contribution_Details.Send_Receipt_via_WhatsApp')
    ->addWhere('id', '=', $id)
    ->execute()->first();
  return $values ?? [];
}

/**
 * The names of the actions a saved search display offers the signed-in user. A
 * search the user may not open offers none.
 */
function search_task_names(string $savedSearch, string $display): array {
  try {
    $tasks = \Civi\Api4\SearchDisplay::getSearchTasks()->setSavedSearch($savedSearch)->setDisplay($display)->execute();
  }
  catch (\Civi\API\Exception\UnauthorizedException $e) {
    return [];
  }
  return array_column((array) $tasks, 'name');
}

/**
 * Deletes a WhatsApp receipt run (its UserJob and queue) when the check ends.
 */
function fixture_run_cleanup(int $userJobId): void {
  check_on_end(function () use ($userJobId) {
    if (getenv('KEEP_FIXTURES') === '1') {
      return;
    }
    $queue = "whatsapp_receipt_$userJobId";
    \Civi\Api4\UserJob::delete(FALSE)->addWhere('id', '=', $userJobId)->execute();
    \Civi\Api4\Queue::delete(FALSE)->addWhere('name', '=', $queue)->execute();
    CRM_Core_DAO::executeQuery('DELETE FROM civicrm_queue_item WHERE queue_name = %1', [1 => [$queue, 'String']]);
  });
}

/**
 * The number of WhatsApp receipt runs on the copy.
 */
function whatsapp_run_count(): int {
  return \Civi\Api4\UserJob::get(FALSE)->addWhere('job_type', '=', 'whatsapp_receipt')->selectRowCount()->execute()->rowCount;
}

/**
 * The HTML a CiviCRM page class renders for these request values.
 */
function render_page(string $class, array $request): string {
  foreach ($request as $key => $value) {
    $_GET[$key] = $_REQUEST[$key] = $value;
  }
  $page = new $class();
  ob_start();
  try {
    $page->run();
    $smarty = CRM_Core_Smarty::singleton();
    $html = ob_get_contents() . $smarty->fetch($page->getTemplateFileName());
  }
  finally {
    ob_end_clean();
    foreach ($request as $key => $value) {
      unset($_GET[$key], $_REQUEST[$key]);
    }
  }
  return $html;
}

/**
 * Where "Is WhatsApp Message Send" is stored: [table, column], read from this
 * copy's configuration (never written into a check).
 */
function whatsapp_sent_column(): array {
  $field = \Civi\Api4\CustomField::get(FALSE)
    ->addSelect('column_name', 'custom_group_id.table_name')
    ->addWhere('custom_group_id.name', '=', 'Contribution_Details')
    ->addWhere('name', '=', 'Is_WhatsApp_Message_Send')
    ->execute()->single();
  return [$field['custom_group_id.table_name'], $field['column_name']];
}

/**
 * The receipt PDFs in the receipts folder.
 */
function receipt_files(): array {
  return glob(rtrim(WP_CONTENT_DIR, '/') . CIVICRM_PERSIST_PDF_PATH . 'receipt_*.pdf') ?: [];
}

/**
 * The text of the receipt PDF a document address points to, read from the
 * receipts folder: what dompdf writes, each page's compressed content with its
 * strings in UTF-16. Pieces are joined as they are, so a check looks for a
 * value, not for a sentence.
 */
function receipt_pdf_text(string $url): string {
  $file = rtrim(WP_CONTENT_DIR, '/') . CIVICRM_PERSIST_PDF_PATH . basename((string) parse_url($url, PHP_URL_PATH));
  check(is_file($file), "the PDF is saved: $file");
  $pdf = file_get_contents($file);
  $escapes = ['n' => "\n", 'r' => "\r", 't' => "\t", 'b' => "\x08", 'f' => "\x0C"];
  $text = '';
  $offset = 0;
  while (preg_match('/\/Length (\d+)[^>]*>>\s*stream\r?\n/', $pdf, $m, PREG_OFFSET_CAPTURE, $offset)) {
    $start = $m[0][1] + strlen($m[0][0]);
    $offset = $start + (int) $m[1][0];
    $content = @zlib_decode(substr($pdf, $start, (int) $m[1][0]));
    if ($content === FALSE || !preg_match_all('/\[(.*?)\]\s*TJ/s', $content, $arrays)) {
      continue;
    }
    foreach ($arrays[1] as $array) {
      preg_match_all('/\(((?:\\\\.|[^\\\\)])*)\)/s', $array, $strings);
      foreach ($strings[1] as $string) {
        $bytes = preg_replace_callback('/\\\\([0-7]{1,3}|.)/s', fn($e) => ctype_digit($e[1]) ? chr(octdec($e[1])) : ($escapes[$e[1]] ?? $e[1]), $string);
        $text .= mb_convert_encoding($bytes, 'UTF-8', 'UTF-16BE');
      }
    }
  }
  return $text;
}

/**
 * The document each receiver was sent since $offset: receiver id => the address
 * Glific was given. A message's document is the one uploaded just before it.
 */
function stub_documents_sent_since(int $offset): array {
  $sent = [];
  $document = NULL;
  foreach (stub_calls_since($offset) as $call) {
    $query = is_array($call['body'] ?? NULL) ? ($call['body']['query'] ?? '') : '';
    $input = $call['body']['variables']['input'] ?? [];
    if (preg_match('/\bcreateMessageMedia\s*\(/', $query)) {
      $document = $input['url'] ?? NULL;
    }
    elseif (preg_match('/\bcreateAndSendMessage\s*\(/', $query)) {
      $sent[$input['receiverId'] ?? ''] = $document;
      $document = NULL;
    }
  }
  return $sent;
}
