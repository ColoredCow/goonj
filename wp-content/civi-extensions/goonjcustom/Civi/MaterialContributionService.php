<?php

namespace Civi;

use Civi\Api4\ActionSchedule;
use Civi\Api4\Activity;
use Civi\Api4\Contact;
use Civi\Api4\EckEntity;
use Civi\Api4\Organization;
use Civi\Api4\Event;
use Civi\Api4\Address;
use Civi\Core\Service\AutoSubscriber;

/**
 *
 */
class MaterialContributionService extends AutoSubscriber {
  const ACTIVITY_SOURCE_RECORD_TYPE_ID = 2;

  /**
   * Fetch the Material Contribution Receipt Reminder ID.
   */
  public static function getContributionReceiptReminderId() {
    try {
      $materialContributionReceiptReminder = ActionSchedule::get(TRUE)
        ->addWhere('name', '=', 'Material_Contribution_Receipt')
        ->execute()->single();

      return $materialContributionReceiptReminder['id'];
    }
    catch (\Exception $e) {
      \CRM_Core_Error::debug_log_message('Error fetching Contribution Receipt Reminder ID: ' . $e->getMessage());
      return NULL;
    }
  }

  /**
   * Er.
   */
  public static function getSubscribedEvents() {
    return [
      '&hook_civicrm_alterMailParams' => 'attachContributionReceiptToEmail',
    ];
  }

  /**
   * Attach material contribution receipt to the email.
   */
  public static function attachContributionReceiptToEmail(&$params, $context = NULL) {
    if (!isset($params['entity_id'])) {
      return;
    }

    $reminderId = (int) $params['entity_id'];
    $contributionReceiptReminderId = self::getContributionReceiptReminderId();

    if ($context !== 'singleEmail' || $reminderId !== $contributionReceiptReminderId) {
      return;
    }

    // Hack: Retrieve the most recent "Material Contribution" activity for this contact.
    $activities = Activity::get(FALSE)
      ->addSelect('*', 'contact.display_name', 'Material_Contribution.Delivered_By', 'Material_Contribution.Delivered_By_Contact', 'Material_Contribution.Goonj_Office', 'Material_Contribution.Collection_Camp.subtype:name', 'Material_Contribution.Institution_Collection_Camp.subtype:name', 'Material_Contribution.Dropping_Center.subtype:name', 'Material_Contribution.Institution_Dropping_Center.subtype:name', 'Material_Contribution.Contribution_Date', 'Material_Contribution.Event')
      ->addJoin('ActivityContact AS activity_contact', 'LEFT')
      ->addJoin('Contact AS contact', 'LEFT')
      ->addWhere('source_contact_id', '=', $params['contactId'])
      ->addWhere('activity_type_id:name', '=', 'Material Contribution')
      ->addWhere('activity_contact.record_type_id', '=', self::ACTIVITY_SOURCE_RECORD_TYPE_ID)
      ->addOrderBy('created_date', 'DESC')
      ->setLimit(1)
      ->execute();

    $contribution = $activities->first();

    $goonjOfficeId = $contribution['Material_Contribution.Goonj_Office'];
    $contributionDate = $contribution['Material_Contribution.Contribution_Date'];

    $subtype = NULL;
    if (!empty($contribution['Material_Contribution.Collection_Camp.subtype:name'])) {
      $subtype = $contribution['Material_Contribution.Collection_Camp.subtype:name'];
    }
    elseif (!empty($contribution['Material_Contribution.Institution_Collection_Camp.subtype:name'])) {
      $subtype = $contribution['Material_Contribution.Institution_Collection_Camp.subtype:name'];
    }
    elseif (!empty($contribution['Material_Contribution.Dropping_Center.subtype:name'])) {
      $subtype = $contribution['Material_Contribution.Dropping_Center.subtype:name'];
    }
    elseif (!empty($contribution['Material_Contribution.Institution_Dropping_Center.subtype:name'])) {
      $subtype = $contribution['Material_Contribution.Institution_Dropping_Center.subtype:name'];
    }

    $contactData = Contact::get(FALSE)
      ->addSelect('email_primary.email', 'phone_primary.phone', 'address_primary.street_address')
      ->addWhere('id', '=', $params['contactId'])
      ->execute()->single();

    $locationAreaOfCamp = self::getContributionCity($contribution, $subtype);

    $email = $contactData['email_primary.email'] ?? 'N/A';
    $phone = $contactData['phone_primary.phone'] ?? 'N/A';
    $contributorAddress = $contactData['address_primary.street_address'] ?? 'N/A';

    if (!$contribution) {
      return;
    }
    $eventId = $contribution['Material_Contribution.Event'];

    $html = self::generateContributionReceiptHtml($contribution, $email, $phone, $locationAreaOfCamp, $contributionDate, $subtype, $eventId, $goonjOfficeId, $contributorAddress);
    $fileName = 'material_contribution_' . $contribution['id'] . '.pdf';
    $params['attachments'][] = \CRM_Utils_Mail::appendPDF($fileName, $html);
  }

  /**
   *
   */
  private static function getContributionCity($contribution, $subtype) {
    $officeId = $contribution['Material_Contribution.Goonj_Office'];
    $eventId = $contribution['Material_Contribution.Event'];

    if ($officeId) {
      $organization = Organization::get(FALSE)
        ->addSelect('address_primary.street_address')
        ->addWhere('id', '=', $officeId)
        ->execute()->single();
      return $organization['address_primary.street_address'] ?? '';
    }

    if ($eventId) {
      try {
        $events = Event::get(FALSE)
          ->addSelect('loc_block_id.address_id')
          ->addJoin('LocBlock AS loc_block', 'LEFT')
          ->addWhere('id', '=', $eventId)
          ->execute()->first();

        $addressId = $events['loc_block_id.address_id'] ?? '';

        $addresses = Address::get(FALSE)
          ->addSelect('street_address')
          ->addWhere('id', '=', $addressId)
          ->execute()->first();

        $streetAddress = $addresses['street_address'] ?? '';

        return $streetAddress ?? '';
      }
      catch (\Exception $e) {
        error_log("Error fetching organization address: " . $e->getMessage());
      }
    }

    $campFieldMapping = [
      'Collection_Camp' => 'Material_Contribution.Collection_Camp',
      'Dropping_Center' => 'Material_Contribution.Dropping_Center',
      'Institution_Collection_Camp' => 'Material_Contribution.Institution_Collection_Camp',
      'Institution_Dropping_Center' => 'Material_Contribution.Institution_Dropping_Center',
    ];

    $campField = $campFieldMapping[$subtype] ?? NULL;
    if (empty($campField)) {
      return;
    }

    $activity = Activity::get(FALSE)
      ->addSelect($campField)
      ->addWhere('id', '=', $contribution['id'])
      ->execute()->single();

    if (empty($activity[$campField])) {
      return '';
    }

    $addressField = ($subtype == 'Collection_Camp')

    ? 'Collection_Camp_Intent_Details.Location_Area_of_camp'
    : (($subtype == 'Dropping_Center')
        ? 'Dropping_Centre.Where_do_you_wish_to_open_dropping_center_Address_'
        : (($subtype == 'Institution_Collection_Camp')
            ? 'Institution_Collection_Camp_Intent.Collection_Camp_Address'
            : (($subtype == 'Institution_Dropping_Center')
                ? 'Institution_Dropping_Center_Intent.Dropping_Center_Address'
                : NULL)));

    $collectionCamp = EckEntity::get('Collection_Camp', TRUE)
      ->addSelect($addressField)
      ->addWhere('id', '=', $activity[$campField])
      ->execute()->single();

    return $collectionCamp[$addressField] ?? '';
  }

  /**
   * Generate the HTML for the PDF from the activity data.
   *
   * @param array $activity
   *   The activity data.
   *
   * @return string
   *   The generated HTML.
   */
  public static function generateContributionReceiptHtml($activity, $email, $phone, $locationAreaOfCamp, $contributionDate, $subtype, $eventId, $goonjOfficeId, $contributorAddress) {
    $activityDate = date("F j, Y", strtotime($activity['activity_date_time']));
    $receivedOnDate = !empty($contributionDate)
    ? date("F j, Y", strtotime($contributionDate))
    : $activityDate;

    // Old Goonj office address for material received before the office moved.
    $oldOfficeAddress = OfficeAddressHistory::oldAddressFor(
      $activity['Material_Contribution.Goonj_Office'] ?? NULL,
      !empty($contributionDate) ? $contributionDate : $activity['activity_date_time']
    );
    if ($oldOfficeAddress !== NULL) {
      $locationAreaOfCamp = htmlspecialchars($oldOfficeAddress);
    }

    // Old or new registered office address, by the activity's created date.
    $office = RegisteredOfficeAddress::forReceipt($activity['created_date'] ?? NULL, '011-26972351/41401216');

    $baseDir = plugin_dir_path(__FILE__) . '../../../themes/goonj-crm/';
    $deliveredBy = !empty($activity['Material_Contribution.Delivered_By']) ? $activity['Material_Contribution.Delivered_By'] : '-';

    $deliveredByContact = !empty($activity['Material_Contribution.Delivered_By_Contact']) ? $activity['Material_Contribution.Delivered_By_Contact'] : '-';
    $paths = [
      'logo' => $baseDir . 'images/goonj-logo.png',
      'qrCode' => $baseDir . 'images/qr-code.png',
      'callIcon' => $baseDir . 'Icon/call.png',
      'domainIcon' => $baseDir . 'Icon/domain.png',
      'emailIcon' => $baseDir . 'Icon/email.png',
      'facebookIcon' => $baseDir . 'Icon/facebook.webp',
      'instagramIcon' => $baseDir . 'Icon/instagram.png',
      'twitterIcon' => $baseDir . 'Icon/twitter.webp',
      'youtubeIcon' => $baseDir . 'Icon/youtube.webp',
    ];

    $imageData = array_map(fn ($path) => base64_encode(file_get_contents($path)), $paths);

    $excludedSubtypes = ['Collection_Camp', 'Dropping_Center', 'Institution_Collection_Camp', 'Institution_Dropping_Center'];

    $subject = $activity['subject'];

    // Conditional subject row.
    $subjectRow = '';
    if (!empty($activity['subject'])) {
      $subjectRow = '
                <tr>
                  <td class="table-header">Description of Material</td>
                  <td style="text-align: center;">' . htmlspecialchars($activity['subject']) . '</td>
                </tr>';
    }

    $deliveredByRow = '';
    if (!in_array($subtype, $excludedSubtypes) && empty($eventId) && (empty($goonjOfficeId) || !empty($subject))) {
      $deliveredByRow = "
        <tr>
          <td class='table-header'>Delivered by (Name & contact no.)</td>
          <td style='text-align: center;'>
            {$deliveredBy}<br>
            {$deliveredByContact}
          </td>
        </tr>";
    }

    $html = <<<HTML
    <html>
      <body style="font-family: Arial, sans-serif; width: 100%;">
        <div style="text-align: center; margin-bottom: 8px; margin-top:-32px;">
          <img src="data:image/png;base64,{$imageData['logo']}" alt="Goonj Logo" style="width: 95px; height: 80px;">
        </div>
        
        <div style="width: 100%; font-size: 11px;">
          <div style="float: left; text-align: left;">
            Material Acknowledgment# {$activity['id']}
          </div>
        </div>
        <br><br>
        <div style="font-weight: bold; font-style: italic; margin-top:-30px; margin-bottom: 6px; font-size: 13px;">
          "We appreciate your contribution of pre-used/new material. Goonj makes sure that the material reaches people with dignity and care."
        </div>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; table-layout:fixed; word-wrap:break-word; font-size: 13px;">
          <style>
            .table-header {
              text-align: left;
              font-weight: bold;
            }
          </style>
          <!-- Table rows for each item -->
          {$subjectRow}
          <tr>
            <td class="table-header">Received On</td>
            <td style="text-align: center;">{$receivedOnDate}</td>
          </tr>
          <tr>
            <td class="table-header">From</td>
            <td style="text-align: center;">{$activity['contact.display_name']}</td>
          </tr>
          <tr>
            <td class="table-header">Address</td>
            <td style="text-align: center;">{$contributorAddress}</td>
          </tr>
          <tr>
            <td class="table-header">Email</td>
            <td style="text-align: center;">{$email}</td>
          </tr>
          <tr>
            <td class="table-header">Phone</td>
            <td style="text-align: center;">{$phone}</td>
          </tr>
          <tr>
            <td class="table-header">Contribution Venue</td>
            <td style="text-align: center;">{$locationAreaOfCamp}</td>
          </tr>
          {$deliveredByRow}
        </tr>

        </table>
        <div style="width: 100%; margin-top: 7px;">
        <div style="float: left; width: 60%; font-size: 11px;">
        <p>Join us, by encouraging your friends, relatives, colleagues, and neighbours to join the journey as all of us have a lot to give.</p>
        <p style="margin-top: 8px;">
        <strong>With Material Money Matters</strong> Your monetary contribution is needed too for sorting, packing, transportation to implementation. (Financial contributions are tax-exempted u/s 80G of IT Act)
      </p>
      <p style="margin-top: 10px; font-size: 9px; float: left">* Received material has 'No Commercial Value' for Goonj.</p>
    </div>
    <div style="float: right; width: 40%; text-align: right; font-size: 9px; font-style: italic;">
    <p>To contribute, please scan the code.</p>
    <img src="data:image/png;base64,{$imageData['qrCode']}" alt="QR Code" style="width: 80px; height: 70px; margin-top: 2px"></div>
        </div>
        <div style="clear: both; margin-top: 10px;"></div>
        <div style="width: 100%; margin-top: 10px; background-color: #f2f2f2; padding: 16px; font-weight: 300; color: #000000">
          <div style="font-size: 11px; margin-bottom: 20px;">
            <div style="position: relative; height: 24px;">
              <div style="font-size: 11px; float: left; color:">
                {$office['address']}
              </div>
              <div style="font-size: 11px; float: right;">
                <img src="data:image/png;base64,{$imageData['callIcon']}" alt="Phone" style="width: 16px; height: 16px; margin-right: 5px;">
                {$office['phone']}
              </div>
            </div>
          </div>
    
          <div style="text-align: center; width: 100%; font-size: 11px; margin-bottom: 20px;">
              <div style="font-size: 11px;">
                <img src="data:image/png;base64,{$imageData['emailIcon']}" alt="Email" style="width: 16px; height: 16px; display: inline;">
                <span style="display: inline; margin-left: 0;">mail@goonj.org</span>
                <img src="data:image/png;base64,{$imageData['domainIcon']}" alt="Website" style="width: 16px; height: 16px; margin-right: 5px;">
                <span style="display: inline; margin-left: 0;">www.goonj.org</span>
              </div>
          </div>
    
          <!-- Social Media Icons -->
          <div style="text-align: center; width: 100%; margin-top: 28px;">
            <a href="https://www.facebook.com/goonj.org" target="_blank"><img src="data:image/webp;base64,{$imageData['facebookIcon']}" alt="Facebook" style="width: 24px; height: 24px; margin-right: 10px;"></a>
            <a href="https://www.instagram.com/goonj/" target="_blank"><img src="data:image/webp;base64,{$imageData['instagramIcon']}" alt="Instagram" style="width: 24px; height: 24px; margin-right: 10px;"></a>
            <a href="https://x.com/goonj" target="_blank"><img src="data:image/webp;base64,{$imageData['twitterIcon']}" alt="Twitter" style="width: 24px; height: 24px; margin-right: 10px;"></a>
            <a href="https://www.youtube.com/channel/UCCq8iYlmjT7rrgPI1VHzIHg" target="_blank"><img src="data:image/webp;base64,{$imageData['youtubeIcon']}" alt="YouTube" style="width: 24px; height: 24px; margin-right: 10px;"></a>
          </div>
        </div>
        <p style="margin-bottom: 2px; text-align: center; font-size: 9px;">* This is a computer-generated acknowledgement, signature is not required.</p>
      </body>
    </html>
    HTML;

    return $html;
  }

  /**
   * Find the Goonj office a material contribution belongs to.
   *
   * Office entries (GCOC) store the office on the contribution itself. Camp,
   * dropping center and event contributions store it on the linked record,
   * in a different field for each type.
   *
   * @param int $activityId
   *   The Material Contribution activity ID.
   *
   * @return string
   *   The office name, or an empty string when no office is found.
   */
  public static function getGoonjOfficeName(int $activityId): string {
    $contribution = Activity::get(FALSE)
      ->addSelect('Material_Contribution.Goonj_Office.display_name', 'Material_Contribution.Collection_Camp', 'Material_Contribution.Dropping_Center', 'Material_Contribution.Institution_Collection_Camp', 'Material_Contribution.Institution_Dropping_Center', 'Material_Contribution.Event')
      ->addWhere('id', '=', $activityId)
      ->execute()->first();

    if (!$contribution) {
      return '';
    }

    if (!empty($contribution['Material_Contribution.Goonj_Office.display_name'])) {
      return $contribution['Material_Contribution.Goonj_Office.display_name'];
    }

    $sourceId = $contribution['Material_Contribution.Collection_Camp']
      ?? $contribution['Material_Contribution.Dropping_Center']
      ?? $contribution['Material_Contribution.Institution_Collection_Camp']
      ?? $contribution['Material_Contribution.Institution_Dropping_Center'];

    if ($sourceId) {
      // A dropping center can be linked through the Collection_Camp field too,
      // so pick the office field by the record's own subtype.
      $officeFieldBySubtype = [
        'Collection_Camp' => 'Collection_Camp_Intent_Details.Goonj_Office',
        'Dropping_Center' => 'Dropping_Centre.Goonj_Office',
        'Institution_Collection_Camp' => 'Institution_collection_camp_Review.Goonj_Office',
        'Institution_Dropping_Center' => 'Institution_Dropping_Center_Review.Goonj_Office',
      ];

      $source = EckEntity::get('Collection_Camp', FALSE)
        ->addSelect('subtype:name')
        ->addWhere('id', '=', $sourceId)
        ->execute()->first();

      $officeField = $officeFieldBySubtype[$source['subtype:name'] ?? ''] ?? NULL;
      if (!$officeField) {
        return '';
      }

      $source = EckEntity::get('Collection_Camp', FALSE)
        ->addSelect($officeField . '.display_name')
        ->addWhere('id', '=', $sourceId)
        ->execute()->first();

      return $source[$officeField . '.display_name'] ?? '';
    }

    if (!empty($contribution['Material_Contribution.Event'])) {
      $event = Event::get(FALSE)
        ->addSelect('Goonj_Events.Coordinating_Goonj_Office.display_name')
        ->addWhere('id', '=', $contribution['Material_Contribution.Event'])
        ->execute()->first();

      return $event['Goonj_Events.Coordinating_Goonj_Office.display_name'] ?? '';
    }

    return '';
  }

}
