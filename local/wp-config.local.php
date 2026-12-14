<?php
// The local copy's settings: refuses to load anywhere else.
if (!getenv('GOONJ_LOCAL')) {
  http_response_code(404);
  exit;
}
/**
 * Settings for a local copy only. bin/local-up copies this to wp-config.php at the
 * repo root, which git ignores. Every value is a placeholder or a stand-in address:
 * no real secret belongs here.
 */
define('DB_NAME', 'wordpress');
define('DB_USER', 'root');
define('DB_PASSWORD', 'local-only');
define('DB_HOST', 'db');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');
foreach (['AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT'] as $k) {
  define($k, 'local-only-' . $k);
}
$table_prefix = 'wp_';
define('WP_HOME', 'http://localhost:8080');
define('WP_SITEURL', 'http://localhost:8080');
define('WP_DEBUG', TRUE);
define('WP_DEBUG_LOG', TRUE);
define('WP_DEBUG_DISPLAY', FALSE);
define('WP_ENVIRONMENT_TYPE', 'local');
define('WP_MEMORY_LIMIT', '768M');

// Goonj's own settings, pointed at the stand-ins (see local/README.md).
define('GOONJ_PUBLIC_BASE_URL', 'http://localhost:8080');
define('GOONJ_ADDRESS_CUTOFF_DATE', '2026-12-07');
define('CIVICRM_GLIFIC_API_BASE_URL', 'http://stubs/glific');
define('CIVICRM_GLIFIC_PHONE', '910000000000');
define('CIVICRM_GLIFIC_PASSWORD', 'local-only');
define('CIVICRM_GLIFIC_TEMPLATE_ID_DEFAULT', '1');
define('CIVICRM_GLIFIC_TEMPLATE_ID_TEAM5000', '2');
define('SUREPASS_PAN_API_BASE_URL', 'http://stubs/surepass/pan');
define('SUREPASS_PAN_API_TOKEN', 'local-only');
// Relative paths: PERSIST is under wp-content, SAVED is the URL path to the same folder.
define('CIVICRM_PERSIST_PDF_PATH', '/uploads/civicrm/receipts/');
define('CIVICRM_SAVED_PDF_PATH', '/wp-content/uploads/civicrm/receipts/');
define('CIVICRM_ALLOWED_API_USER_ID', 1);
// WordPress email: its default sender (wordpress@localhost) is refused, so give it one.
// PHP's mail goes to the Mailpit stand-in (see local/Dockerfile).
$GLOBALS['wp_filter']['wp_mail_from'][10][] = ['function' => fn() => 'local@goonj.test', 'accepted_args' => 1];
// WordPress makes no web requests outside this machine (no update checks, no plugin feeds):
// only the stand-ins are reachable through its HTTP API.
define('WP_HTTP_BLOCK_EXTERNAL', TRUE);
define('WP_ACCESSIBLE_HOSTS', 'stubs,mail');
define('AUTOMATIC_UPDATER_DISABLED', TRUE);
// CiviCRM's extensions feed (civicrm.org) is off: only a real FALSE turns it off.
$GLOBALS['civicrm_setting']['domain']['ext_repo_url'] = FALSE;
// Sentry is left unset on purpose: nothing reaches production's Sentry.

if (!defined('ABSPATH')) {
  define('ABSPATH', __DIR__ . '/');
}
require_once ABSPATH . 'wp-settings.php';
