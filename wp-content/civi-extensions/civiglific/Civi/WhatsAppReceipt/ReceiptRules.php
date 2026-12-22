<?php

namespace Civi\WhatsAppReceipt;

use Civi\Api4\Contribution;

/**
 * Which contributions get a WhatsApp receipt: what is read about each, and the
 * rules, in one place. The confirmation counts with the same rules as the send.
 */
class ReceiptRules {

  /**
   * Read what the rules and the receipt need, for many contributions at once.
   *
   * Runs without permission checks: the bulk send runs on the worker with no
   * signed-in user. Who may send is checked before (WhatsAppReceipt API).
   *
   * @param int[] $contributionIds
   *
   * @return array
   *   Keyed by contribution id; each row has id, contact_id, status (name),
   *   invoice_number, is_sent, has_email (any email address that isn't empty),
   *   phone (the contact's primary phone, as stored), display_name,
   *   total_amount, currency and page_name. An id that doesn't exist has no row.
   */
  public static function load(array $contributionIds): array {
    $contributionIds = array_values(array_unique(array_map('intval', $contributionIds)));
    if (!$contributionIds) {
      return [];
    }
    $rows = Contribution::get(FALSE)
      ->addSelect('id', 'contact_id', 'contribution_status_id:name', 'invoice_number', 'Contribution_Details.Is_WhatsApp_Message_Send', 'contact_id.display_name', 'total_amount', 'currency', 'contribution_page_id:name')
      ->addSelect('GROUP_FIRST(phone.phone ORDER BY phone.id ASC) AS primary_phone', 'COUNT(DISTINCT email.id) AS email_count')
      ->addJoin('Phone AS phone', 'LEFT', ['phone.contact_id', '=', 'contact_id'], ['phone.is_primary', '=', TRUE])
      ->addJoin('Email AS email', 'LEFT', ['email.contact_id', '=', 'contact_id'], ['email.email', 'IS NOT EMPTY'])
      ->addWhere('id', 'IN', $contributionIds)
      ->addGroupBy('id')
      ->execute();
    $loaded = [];
    foreach ($rows as $row) {
      $loaded[(int) $row['id']] = [
        'id' => (int) $row['id'],
        'contact_id' => (int) $row['contact_id'],
        'status' => $row['contribution_status_id:name'],
        'invoice_number' => $row['invoice_number'],
        'is_sent' => !empty($row['Contribution_Details.Is_WhatsApp_Message_Send']),
        'has_email' => !empty($row['email_count']),
        'phone' => $row['primary_phone'],
        'display_name' => $row['contact_id.display_name'],
        'total_amount' => $row['total_amount'],
        'currency' => $row['currency'],
        'page_name' => $row['contribution_page_id:name'],
      ];
    }
    return $loaded;
  }

  /**
   * Whether one contribution's receipt goes, and if not, why.
   *
   * The first rule that applies gives the result.
   *
   * @param array $row
   *   A row from load().
   * @param string $mode
   *   ReceiptSender::BULK: not Completed, already sent, has an email address, no
   *   phone, no receipt number. ReceiptSender::SINGLE, the contribution form's
   *   send, keeps its own rules: already sent, no receipt number, no phone.
   *
   * @return string|null
   *   NULL to send; otherwise a Result code.
   */
  public static function evaluate(array $row, string $mode): ?string {
    $noPhone = trim((string) $row['phone']) === '';
    $noReceiptNumber = trim((string) $row['invoice_number']) === '';
    $rules = $mode === ReceiptSender::SINGLE
      ? [
        Result::ALREADY_SENT => $row['is_sent'],
        Result::NO_RECEIPT_NUMBER => $noReceiptNumber,
        Result::NO_PHONE => $noPhone,
      ]
      : [
        Result::NOT_COMPLETED => $row['status'] !== 'Completed',
        Result::ALREADY_SENT => $row['is_sent'],
        Result::HAS_EMAIL => $row['has_email'],
        Result::NO_PHONE => $noPhone,
        Result::NO_RECEIPT_NUMBER => $noReceiptNumber,
      ];
    foreach ($rules as $code => $applies) {
      if ($applies) {
        return $code;
      }
    }
    return NULL;
  }

}
