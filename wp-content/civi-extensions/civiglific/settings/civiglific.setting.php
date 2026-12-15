<?php

/**
 * @file
 * Glific token storage.
 *
 * Set by the CRM only, encrypted with CiviCRM's CRED key. Kept as settings
 * (civicrm_setting table) and not in the cache, so clearing CiviCRM's caches
 * does not force a new Glific login. Not shown on any settings page.
 */

return [
  'civiglific_access_token' => [
    'name' => 'civiglific_access_token',
    'type' => 'Array',
    'default' => NULL,
    'title' => 'Glific access token (encrypted)',
    'description' => 'Set by the CRM. Do not edit.',
    'is_domain' => 1,
    'is_contact' => 0,
  ],
  'civiglific_renewal_token' => [
    'name' => 'civiglific_renewal_token',
    'type' => 'Array',
    'default' => NULL,
    'title' => 'Glific renewal token (encrypted)',
    'description' => 'Set by the CRM. Do not edit.',
    'is_domain' => 1,
    'is_contact' => 0,
  ],
];
