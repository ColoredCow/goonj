<?php

namespace Civi;

use Civi\Api4\CustomValue;

/**
 * Old Goonj office addresses, kept by admins on the office contact.
 *
 * When a Goonj office moves, an admin first adds a row in the office's
 * "Office Address History" tab with the old address and the last date it was
 * used (Used Until), then updates the office address. Material receipts for
 * contributions received on or before that date show the old address as the
 * Contribution Venue, also when they are regenerated later. Later
 * contributions show the office's current address.
 *
 * The received date is the date printed on the receipt: the Contribution
 * Date, or the activity date when there is none (QR entries).
 */
class OfficeAddressHistory {

  /**
   * Returns the old address of an office for a received date, if any.
   *
   * When an office has moved more than once, the row with the earliest
   * Used Until date on or after the received date wins.
   *
   * @param int|string|null $officeId
   *   The Goonj office contact ID of the contribution.
   * @param string|null $receivedDate
   *   The date the material was received.
   *
   * @return string|null
   *   The old address, or NULL when the office's current address applies.
   */
  public static function oldAddressFor($officeId, ?string $receivedDate): ?string {
    if (empty($officeId) || empty($receivedDate)) {
      return NULL;
    }

    $receivedTime = strtotime($receivedDate);
    if ($receivedTime === FALSE) {
      \Civi::log()->warning('Office address history: could not read the received date, showing the current address', [
        'officeId' => $officeId,
        'receivedDate' => $receivedDate,
      ]);
      return NULL;
    }

    try {
      $oldAddress = CustomValue::get('Office_Address_History', FALSE)
        ->addSelect('Old_Address')
        ->addWhere('entity_id', '=', $officeId)
        ->addWhere('Used_Until', '>=', date('Y-m-d', $receivedTime))
        ->addOrderBy('Used_Until', 'ASC')
        ->setLimit(1)
        ->execute()->first();
    }
    catch (\Exception $e) {
      \Civi::log()->warning('Office address history: could not read old addresses, showing the current address', [
        'officeId' => $officeId,
        'error' => $e->getMessage(),
      ]);
      return NULL;
    }

    return !empty($oldAddress['Old_Address']) ? $oldAddress['Old_Address'] : NULL;
  }

}
