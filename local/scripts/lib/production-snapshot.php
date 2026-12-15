<?php
if (PHP_SAPI !== 'cli') {
  exit;
}

/**
 * Production's configuration is not kept in this public repo. ColoredCow keeps it
 * privately; docker-compose mounts the folder GOONJ_CONFIG_DIR names (local/.env)
 * at /var/www/html/local-config. See local/README.md.
 */
function goonj_local_config_file(string $name = 'production-snapshot.json'): string {
  return '/var/www/html/local-config/' . $name;
}

function goonj_local_snapshot(): array {
  $file = goonj_local_config_file();
  if (!is_file($file)) {
    throw new Exception("Production's configuration not found at $file: set GOONJ_CONFIG_DIR in local/.env (local/README.md).");
  }
  return json_decode(file_get_contents($file), TRUE);
}
/**
 * The snapshot of production's configuration that local copies apply
 * (production-snapshot.json in the private configuration folder). Shared by export-configuration.php, which
 * writes it, and local-apply-snapshot.php, which applies it.
 */

/**
 * Settings never put in the snapshot: secrets, and values that belong to one
 * server (paths, URLs, database, environment, mail server, run state).
 */
function goonj_snapshot_skipped_setting(string $name): bool {
  if (preg_match('/(secret|password|passwd|token|api_?key|access_key|dsn|credential|private)/i', $name)) {
    return TRUE;
  }
  return in_array($name, [
    'installed', 'domain', 'site_id', 'resCacheCode', 'environment', 'debug_enabled', 'backtrace',
    'civicrm_db_name', 'civicrm_db_user', 'civicrm_db_host', 'civicrm_db_port',
    'wpLoadPhp', 'wpBasePage', 'userFrameworkResourceURL', 'userFrameworkUsersTableName',
    'imageUploadURL', 'extensionsURL', 'extensionsDir', 'ext_repo_url', 'uploadDir',
    'imageUploadDir', 'customFileUploadDir', 'dompdf_font_dir', 'mosaico_custom_templates_dir',
    'mosaico_custom_templates_url', 'mailing_backend', 'secure_cache_timeout_minutes',
    'core_maintenance_mode', 'queue_paused', 'enableSSL', 'verifySSL',
    'razorpay_reconciliation_last_date', 'qrcode_events', 'default_invoice_page', 'autocomplete_displays',
    'blogUrl', 'communityMessagesUrl', 'gettingStartedUrl', 'ses_region', 'contribution_invoice_settings',
  ], TRUE);
}

/**
 * Masks identifiers that must not reach the public repo: PAN numbers in templates.
 */
function goonj_snapshot_mask($value) {
  return is_string($value) ? preg_replace('/\b[A-Z]{5}[0-9]{4}[A-Z]/', 'XXXXX0000X', $value) : $value;
}

/**
 * Option groups whose values the snapshot carries.
 */
function goonj_snapshot_option_groups(): array {
  return ['payment_instrument', 'pdf_format'];
}

/**
 * The kinds of configuration bin/local-check compares with production, by count.
 */
function goonj_snapshot_counted_entities(): array {
  return [
    'FinancialType', 'PaymentProcessor', 'ContributionPage', 'PriceSet', 'MessageTemplate', 'SavedSearch',
    'SearchDisplay', 'Afform', 'Navigation', 'Group', 'ACL', 'ACLEntityRole', 'LocationType', 'RelationshipType',
    'OptionGroup', 'OptionValue', 'Job', 'Dashboard', 'UFGroup', 'UFField', 'Tag', 'WordReplacement',
    'ActionSchedule', 'CiviRulesRule', 'CiviRulesRuleAction', 'CiviRulesRuleCondition', 'CustomGroup', 'CustomField',
    'EckEntityType', 'ContactType', 'StateProvince', 'SiteEmailAddress', 'SiteToken', 'DedupeRuleGroup', 'DedupeRule',
    'ContactLayout', 'ReportInstance', 'ParticipantStatusType', 'PaymentProcessorType', 'Campaign',
  ];
}

/**
 * Builds the snapshot from the site this runs on.
 */
function goonj_production_snapshot(): array {
  // Through the Setting API, the same form local-apply-snapshot.php sets them in.
  $settings = [];
  foreach (\Civi\Api4\Setting::get(FALSE)->execute() as $setting) {
    if (!goonj_snapshot_skipped_setting($setting['name'])) {
      $settings[$setting['name']] = $setting['value'];
    }
  }
  ksort($settings);

  $records = [];
  $records[] = [
    'entity' => 'Domain',
    'values' => \Civi\Api4\Domain::get(FALSE)->addSelect('name', 'description')->addWhere('is_active', '=', TRUE)->execute()->first(),
  ];
  $address = \Civi\Api4\Address::get(FALSE)
    ->addSelect('street_address', 'supplemental_address_1', 'supplemental_address_2', 'supplemental_address_3', 'city', 'postal_code', 'state_province_id:name', 'country_id:name')
    ->addJoin('Domain AS domain', 'INNER', ['domain.contact_id', '=', 'contact_id'])
    ->addWhere('domain.is_active', '=', TRUE)
    ->addWhere('is_primary', '=', TRUE)
    ->execute()->first();
  if ($address) {
    $records[] = ['entity' => 'DomainAddress', 'values' => array_filter($address, fn($v) => $v !== NULL && $v !== '')];
  }

  foreach (\Civi\Api4\FinancialType::get(FALSE)->addSelect('name', 'label', 'description', 'is_deductible', 'is_reserved', 'is_active')->addOrderBy('id')->execute() as $type) {
    $records[] = ['entity' => 'FinancialType', 'match' => ['name'], 'values' => $type];
  }

  $options = \Civi\Api4\OptionValue::get(FALSE)
    ->addSelect('option_group_id:name', 'name', 'label', 'value', 'grouping', 'filter', 'is_default', 'is_reserved', 'is_active', 'weight', 'description')
    ->addWhere('option_group_id:name', 'IN', goonj_snapshot_option_groups())
    ->addOrderBy('option_group_id')->addOrderBy('weight')
    ->execute();
  foreach ($options as $option) {
    $option['option_group_id.name'] = $option['option_group_id:name'];
    unset($option['option_group_id:name'], $option['id']);
    $records[] = ['entity' => 'OptionValue', 'match' => ['option_group_id', 'name'], 'values' => $option];
  }

  // The "From" addresses: their own table since CiviCRM 6.
  foreach (\Civi\Api4\SiteEmailAddress::get(FALSE)->addSelect('display_name', 'email', 'description', 'is_default', 'is_active')->addOrderBy('id')->execute() as $address) {
    unset($address['id']);
    $records[] = ['entity' => 'SiteEmailAddress', 'match' => ['email'], 'values' => $address];
  }

  // Site tokens, such as the message header every receipt template prints.
  foreach (\Civi\Api4\SiteToken::get(FALSE)->addSelect('name', 'label', 'body_html', 'body_text', 'is_active', 'is_reserved')->execute() as $token) {
    unset($token['id']);
    $records[] = ['entity' => 'SiteToken', 'match' => ['name'], 'values' => array_map('goonj_snapshot_mask', $token)];
  }

  // The receipt templates: every contribution workflow template, default and reserved copy.
  $templates = \Civi\Api4\MessageTemplate::get(FALSE)
    ->addSelect('workflow_name', 'msg_title', 'msg_subject', 'msg_text', 'msg_html', 'is_default', 'is_reserved', 'is_active', 'pdf_format_id:name')
    ->addWhere('workflow_name', 'LIKE', 'contribution_%')
    ->addWhere('is_default', '=', TRUE)
    ->addOrderBy('workflow_name')
    ->execute();
  foreach ($templates as $template) {
    unset($template['id']);
    $template = array_map('goonj_snapshot_mask', $template);
    $records[] = ['entity' => 'MessageTemplate', 'match' => ['workflow_name', 'is_default', 'is_reserved'], 'values' => $template];
  }

  // How many of each kind of configuration production has, for bin/local-check.
  $counts = [];
  foreach (goonj_snapshot_counted_entities() as $entity) {
    try {
      $counts[$entity] = civicrm_api4($entity, 'get', ['select' => ['row_count'], 'checkPermissions' => FALSE])->count();
    }
    catch (\Throwable $e) {
      // An entity this site doesn't have.
    }
  }

  // WordPress roles and their capabilities (CiviCRM's permissions on WordPress).
  $wpRoles = [];
  foreach (wp_roles()->roles as $name => $role) {
    $caps = array_keys(array_filter($role['capabilities']));
    sort($caps);
    $wpRoles[$name] = ['label' => $role['name'], 'caps' => $caps];
  }
  ksort($wpRoles);

  return [
    'exported' => date('Y-m-d'),
    'note' => 'Production configuration applied only on local copies. Written by local/scripts/export-configuration.php; see local/README.md.',
    'settings' => $settings,
    'records' => $records,
    'counts' => $counts,
    'wordpress_roles' => ['exported' => date('Y-m-d'), 'roles' => $wpRoles],
  ];
}

/**
 * Production refers to custom fields by id (`custom_123`, in profiles and in
 * receipt templates); this copy's ids differ. A field's column name ends with the
 * id it was made with on production (`some_field_123`), so that suffix finds
 * the local field. Ids with no local field are left as they are.
 */
function goonj_local_custom_ids(string $text): string {
  static $map = NULL;
  if ($map === NULL) {
    $map = [];
    foreach (\Civi\Api4\CustomField::get(FALSE)->addSelect('id', 'column_name')->execute() as $field) {
      if (preg_match('/_(\d+)$/', $field['column_name'], $m)) {
        $map[$m[1]] = $field['id'];
      }
    }
  }
  return preg_replace_callback('/\bcustom_(\d+)\b/', fn($m) => 'custom_' . ($map[$m[1]] ?? $m[1]), $text);
}
