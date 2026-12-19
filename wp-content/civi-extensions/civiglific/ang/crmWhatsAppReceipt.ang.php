<?php

/**
 * @file
 * The "Send Receipt via WhatsApp" action's dialog on SearchKit searches.
 *
 * Offered by Civi\WhatsAppReceipt\ReceiptAccess.
 */

use Civi\WhatsAppReceipt\ReceiptAccess;

return [
  'js' => ['ang/crmWhatsAppReceipt.js', 'ang/crmWhatsAppReceipt/*.js'],
  'partials' => ['ang/crmWhatsAppReceipt'],
  'requires' => [],
  'settingsFactory' => [ReceiptAccess::class, 'angularSettings'],
];
