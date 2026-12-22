<?php

namespace Civi\WhatsAppReceipt;

use Civi\Api4\Contribution;

/**
 * The receipt PDF a WhatsApp receipt carries: the same receipt as the email one,
 * saved where Glific can download it.
 */
class ReceiptPdf {

  /**
   * Render a contribution's receipt as a PDF, save it, and return its address.
   *
   * Rendering the receipt sets the contribution's receipt date when it is empty,
   * as an emailed receipt does. Each PDF gets a new random name, so its address
   * can't be guessed from the contribution.
   *
   * @param int $contributionId
   * @param array $row
   *   The contribution's row from ReceiptRules::load().
   *
   * @return string
   *   The PDF's public address, for Glific to download.
   *
   * @throws \Exception
   *   When the PDF can't be made or saved.
   */
  public static function make(int $contributionId, array $row): string {
    $contributionData = Contribution::get(FALSE)
      ->addSelect('total_amount', 'is_test', 'fee_amount', 'net_amount', 'trxn_id', 'receive_date', 'contribution_status_id', 'contact_id')
      ->addWhere('id', '=', $contributionId)
      ->execute()->first();

    $input = [
      'amount' => $contributionData['total_amount'] ?? NULL,
      'is_test' => $contributionData['is_test'] ?? 0,
      'fee_amount' => $contributionData['fee_amount'] ?? 0,
      'net_amount' => $contributionData['net_amount'] ?? 0,
      'trxn_id' => $contributionData['trxn_id'] ?? '',
      'trxn_date' => $contributionData['receive_date'] ?? NULL,
      'receipt_update' => 1,
      'contribution_status_id' => $contributionData['contribution_status_id'] ?? NULL,
      // As before this was moved here: the receipt is rendered without a payment processor.
      'payment_processor_id' => NULL,
    ];
    $ids = [
      'contact' => $contributionData['contact_id'] ?? $row['contact_id'] ?? NULL,
      'contribution' => $contributionId,
      'contributionRecur' => NULL,
      'contributionPage' => NULL,
      'membership' => NULL,
      'participant' => NULL,
      'event' => NULL,
    ];

    $pdfFormatId = NULL;
    if (class_exists('\CRM_Core_BAO_PdfFormat')) {
      $def = \CRM_Core_BAO_PdfFormat::getDefaultValues();
      $pdfFormatId = $def['id'] ?? NULL;
    }

    $messages = [];
    $mail = \CRM_Contribute_BAO_Contribution::sendMail($input, $ids, $contributionId, TRUE);

    if (!empty($mail['html'])) {
      $messages[] = $mail['html'];
    }
    elseif (!empty($mail['body'])) {
      $messages[] = nl2br(htmlspecialchars($mail['body']));
    }
    else {
      $messages[] = "<html><body><h3>Contribution Receipt</h3><p>Contribution ID: {$contributionId}</p></body></html>";
    }

    $fileNameForPdf = 'receipt_' . self::randomDigits(32) . '.pdf';
    $pdfBinary = \CRM_Utils_PDF_Utils::html2pdf($messages, $fileNameForPdf, TRUE, $pdfFormatId);
    if (empty($pdfBinary)) {
      throw new \Exception("PDF generation failed for contribution {$contributionId}");
    }

    // Save PDF to persistent location.
    $uploadBase = defined('WP_CONTENT_DIR') ? rtrim(WP_CONTENT_DIR, '/') : rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/');
    $saveDir = $uploadBase . CIVICRM_PERSIST_PDF_PATH;

    if (!file_exists($saveDir)) {
      mkdir($saveDir, 0755, TRUE);
    }

    $savePath = $saveDir . $fileNameForPdf;
    if (@file_put_contents($savePath, $pdfBinary) === FALSE) {
      throw new \Exception("Failed to save PDF to {$savePath}");
    }

    $baseUrl = rtrim(\CRM_Core_Config::singleton()->userFrameworkBaseURL, '/');
    return $baseUrl . CIVICRM_SAVED_PDF_PATH . $fileNameForPdf;
  }

  /**
   * A string of random digits, for a PDF's name.
   *
   * Digits only: the servers' clean-up deletes only receipt_<digits>.pdf.
   */
  private static function randomDigits(int $length): string {
    $digits = '';
    for ($i = 0; $i < $length; $i++) {
      $digits .= random_int(0, 9);
    }
    return $digits;
  }

}
