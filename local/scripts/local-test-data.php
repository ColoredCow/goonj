<?php
if (PHP_SAPI !== 'cli') {
  exit;
}
/**
 * Test data for a local copy: made-up people only, never copied from a real site.
 * Run by bin/local-up on the first run: cv scr local/scripts/local-test-data.php
 * Emails end in @goonj.test and phones start 90000. It covers the cases a WhatsApp
 * receipt run needs: several contributions, one already sent, one contact with no phone.
 * The chapter roles' logins are put in one chapter, with two made-up donors there to see.
 */
if (!getenv('GOONJ_LOCAL')) {
  throw new Exception('Local copies only: GOONJ_LOCAL is not set.');
}

// Goonj's invoice counter (CollectionCampService::generateInvoiceNumber). It is a live counter,
// so it is seeded here, never kept in managed configuration. Local prefix, starting at 0.
$seqGroup = \Civi\Api4\OptionGroup::get(FALSE)->addWhere('name', '=', 'invoice_sequence')->execute()->first()
  ?? \Civi\Api4\OptionGroup::create(FALSE)->addValue('name', 'invoice_sequence')->addValue('title', 'Invoice sequence')->execute()->first();
if (!\Civi\Api4\OptionValue::get(FALSE)->addWhere('option_group_id', '=', $seqGroup['id'])->addWhere('name', '=', 'GNJCRM_26_27')->execute()->count()) {
  \Civi\Api4\OptionValue::create(FALSE)
    ->addValue('option_group_id', $seqGroup['id'])
    ->addValue('name', 'GNJCRM_26_27')
    ->addValue('label', 'LOCAL/26-27/')
    ->addValue('value', '0')
    ->execute();
}

// [first name, phone or NULL, amounts given (Monetary, completed), WhatsApp receipt already sent?]
$people = [
  ['Asha', '9000000001', [500, 1200], FALSE],
  ['Ravi', '9000000002', [2500], TRUE],
  ['Meera', NULL, [750], FALSE],
  ['Kabir', '9000000004', [100, 100, 3000], FALSE],
];
$given = 0;
foreach ($people as [$first, $phone, $amounts, $alreadySent]) {
  $email = strtolower($first) . '@goonj.test';
  if (\Civi\Api4\Contact::get(FALSE)->addWhere('email_primary.email', '=', $email)->execute()->count()) {
    continue;
  }
  $create = \Civi\Api4\Contact::create(FALSE)
    ->addValue('contact_type', 'Individual')
    ->addValue('first_name', $first)
    ->addValue('last_name', 'Test')
    ->addValue('email_primary.email', $email);
  if ($phone) {
    $create->addValue('phone_primary.phone', $phone);
  }
  $contactId = $create->execute()->first()['id'];
  foreach ($amounts as $amount) {
    \Civi\Api4\Contribution::create(FALSE)
      ->addValue('contact_id', $contactId)
      ->addValue('financial_type_id:name', 'Donation')
      ->addValue('total_amount', $amount)
      ->addValue('contribution_status_id:name', 'Completed')
      ->addValue('payment_instrument_id:name', 'Cash')
      ->addValue('receive_date', 'now')
      ->addValue('Contribution_Details.Is_WhatsApp_Message_Send', $alreadySent)
      ->execute();
    $given++;
  }
}
echo "Test people: " . count($people) . ", monetary contributions: $given\n";

// One made-up login per production role, to see the CRM as each role does.
// User name and password are both the role's name; email <role>@goonj.test.
require_once __DIR__ . '/lib/production-snapshot.php';
$snapshot = goonj_local_snapshot();
$logins = 0;
foreach (array_keys($snapshot['wordpress_roles']['roles'] ?? []) as $role) {
  if (!get_role($role) || username_exists($role)) {
    continue;
  }
  $userId = wp_insert_user([
    'user_login' => $role,
    'user_pass' => $role,
    'user_email' => "$role@goonj.test",
    'display_name' => "Test $role",
    'role' => $role,
  ]);
  if (!is_wp_error($userId)) {
    $logins++;
  }
}
echo "Test logins: $logins, one per role\n";

// A chapter login sees only its chapter's people: each chapter's team group is given an access
// role over that chapter's contacts group. So the chapter roles' logins go in one chapter's team,
// and two made-up donors in its contacts group, or those logins see no donor at all. The chapter
// is the first, by group id, whose team reaches a contacts group; the run says which.
$chapter = NULL;
$teams = \Civi\Api4\Group::get(FALSE)
  ->addSelect('id', 'title')
  ->addWhere('Chapter_Contact_Group.Use_Case', '=', 'chapter-team')
  ->addOrderBy('id')
  ->execute();
foreach ($teams as $team) {
  $aclRoles = \Civi\Api4\ACLEntityRole::get(FALSE)
    ->addWhere('entity_table', '=', 'civicrm_group')
    ->addWhere('entity_id', '=', $team['id'])
    ->addWhere('is_active', '=', TRUE)
    ->execute()->column('acl_role_id');
  $reached = $aclRoles ? \Civi\Api4\ACL::get(FALSE)
    ->addWhere('entity_table', '=', 'civicrm_acl_role')
    ->addWhere('entity_id', 'IN', $aclRoles)
    ->addWhere('object_table', '=', 'civicrm_group')
    ->addWhere('is_active', '=', TRUE)
    ->execute()->column('object_id') : [];
  $contactsGroup = $reached ? \Civi\Api4\Group::get(FALSE)
    ->addSelect('id', 'title')
    ->addWhere('id', 'IN', $reached)
    ->addWhere('Chapter_Contact_Group.Use_Case', '=', 'chapter-contacts')
    ->execute()->first() : NULL;
  if ($contactsGroup) {
    $chapter = ['team' => $team, 'contacts' => $contactsGroup];
    break;
  }
}
if (!$chapter) {
  echo "Chapter logins: no chapter team with a contacts group, so none was given a chapter\n";
}
else {
  // The chapter roles are the production roles with "chapter" in their
  // name: today mmt_and_accounts_chapter_team, project_team_chapter and
  // urban_ops_and_accounts_chapter_team. One added later is picked up too.
  $inTeam = 0;
  foreach (array_keys($snapshot['wordpress_roles']['roles'] ?? []) as $role) {
    $user = str_contains($role, 'chapter') ? get_user_by('login', $role) : FALSE;
    $contactId = $user ? CRM_Core_BAO_UFMatch::getContactId($user->ID) : NULL;
    if (!$contactId) {
      continue;
    }
    \Civi\Api4\GroupContact::save(FALSE)
      ->setMatch(['group_id', 'contact_id'])
      ->addRecord(['group_id' => $chapter['team']['id'], 'contact_id' => $contactId, 'status' => 'Added'])
      ->execute();
    $inTeam++;
  }

  // [first name, phone or NULL, amount given (Monetary, completed)]
  $chapterPeople = [
    ['Lata', '9000000011', 500],
    ['Dev', NULL, 800],
  ];
  foreach ($chapterPeople as [$first, $phone, $amount]) {
    $email = strtolower($first) . '@goonj.test';
    $contactId = \Civi\Api4\Contact::get(FALSE)->addWhere('email_primary.email', '=', $email)->execute()->first()['id'] ?? NULL;
    if (!$contactId) {
      $create = \Civi\Api4\Contact::create(FALSE)
        ->addValue('contact_type', 'Individual')
        ->addValue('first_name', $first)
        ->addValue('last_name', 'Test')
        ->addValue('email_primary.email', $email);
      if ($phone) {
        $create->addValue('phone_primary.phone', $phone);
      }
      $contactId = $create->execute()->first()['id'];
    }
    // The donation is checked on its own, so a run that stopped after
    // making the donor still gives them their donation.
    if (!\Civi\Api4\Contribution::get(FALSE)->selectRowCount()->addWhere('contact_id', '=', $contactId)->execute()->count()) {
      \Civi\Api4\Contribution::create(FALSE)
        ->addValue('contact_id', $contactId)
        ->addValue('financial_type_id:name', 'Donation')
        ->addValue('total_amount', $amount)
        ->addValue('contribution_status_id:name', 'Completed')
        ->addValue('payment_instrument_id:name', 'Cash')
        ->addValue('receive_date', 'now')
        ->execute();
    }
    \Civi\Api4\GroupContact::save(FALSE)
      ->setMatch(['group_id', 'contact_id'])
      ->addRecord(['group_id' => $chapter['contacts']['id'], 'contact_id' => $contactId, 'status' => 'Added'])
      ->execute();
  }
  // CiviCRM keeps who may see whom in a cache, which a run on a copy
  // already in use leaves stale.
  CRM_ACL_BAO_Cache::resetCache();
  echo "Chapter logins: $inTeam in {$chapter['team']['title']}; " . count($chapterPeople) . " made-up donors in {$chapter['contacts']['title']}\n";
}
