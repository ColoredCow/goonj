<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo',
        'title' => 'Baithak :: Do you want your stay arrangement to be made at Goonj? (Goonj can provide basic accommodation) *  Yes',
        'data_type' => 'String',
        'is_reserved' => FALSE,
        'option_value_fields' => [
          'name',
          'label',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
        'title' => 'Baithak :: A minimum participation fee of ₹500 per person is required to cover food, accommodation, and event coordination costs. As we follow a gift economy model, you are welcome to contribute any amount above ₹500 based on your capacity and willingn...',
        'data_type' => 'String',
        'is_reserved' => FALSE,
        'option_value_fields' => [
          'name',
          'label',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo_OptionValue_Yes',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo',
        'label' => 'Yes',
        'value' => '1',
        'name' => 'Yes',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo_OptionValue_No',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo',
        'label' => 'No',
        'value' => '2',
        'name' => 'No',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_A_minimum_participation_fee_of_500_per_person_is_re_OptionValue_Yes_I_think_gift_economy_is_a_g',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
        'label' => 'Yes, I think gift economy is a good idea and I will gift as much as I can',
        'value' => '1',
        'name' => 'Yes_I_think_gift_economy_is_a_g',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_A_minimum_participation_fee_of_500_per_person_is_re_OptionValue_No_I_think_such_spaces_should_b',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
        'label' => 'No, I think such spaces should be free of cost though I have the financial ability to pay',
        'value' => '2',
        'name' => 'No_I_think_such_spaces_should_b',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Baithak_A_minimum_participation_fee_of_500_per_person_is_re_OptionValue_I_would_like_to_gift_whenever_I',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
        'label' => 'I would like to gift whenever I am capable, I do not have the financial ability to pay it now',
        'value' => '3',
        'name' => 'I_would_like_to_gift_whenever_I',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Baithak',
        'title' => 'Baithak',
        'extends' => 'Participant',
        'extends_entity_column_id' => 3,
        'collapse_display' => TRUE,
        'weight' => 77,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-06-01 16:54:03',
        'extends_entity_column_value:name' => [
          'Baithak',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Second_Attendee_s_Name',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Second_Attendee_s_Name',
        'label' => 'Second Attendee\'s Name',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'second_attendee_s_name_939',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Second_Attendee_s_Email_Id',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Second_Attendee_s_Email_Id',
        'label' => 'Second Attendee\'s Email-Id',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'second_attendee_s_email_id_941',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Second_Attendee_s_Designation',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Second_Attendee_s_Designation',
        'label' => 'Second Attendee\'s Designation',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'second_attendee_s_designation_942',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Second_Attendee_s_Social_Media_Profiles_Eg_Facebook_Twitter_Link',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Second_Attendee_s_Social_Media_Profiles_Eg_Facebook_Twitter_Link',
        'label' => 'Second Attendee\'s Social Media Profiles: (Eg. Facebook, Twitter, LinkedIn etc.)',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'second_attendee_s_social_media_p_943',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Second_Attendee_s_Contact_No',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Second_Attendee_s_Contact_No',
        'label' => 'Second Attendee\'s Contact No',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'second_attendee_s_contact_no_945',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Year_of_Establishment',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Year_of_Establishment',
        'label' => 'Year of Establishment',
        'html_type' => 'Text',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'year_of_establishment_946',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Please_provide_a_brief_profile_of_your_organisation',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Please_provide_a_brief_profile_of_your_organisation',
        'label' => 'Please provide a brief profile of your organisation',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'please_provide_a_brief_profile_o_947',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_What_are_your_expectations_from_Baithak_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'What_are_your_expectations_from_Baithak_',
        'label' => 'What are your expectations from Baithak ?',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'what_are_your_expectations_from__948',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Have_you_attended_previous_Baithak_or_any_similar_programs_in_th',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Have_you_attended_previous_Baithak_or_any_similar_programs_in_th',
        'label' => 'Have you attended previous Baithak or any similar programs in the past? If yes, please provide details',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'have_you_attended_previous_baith_949',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Do_you_want_your_stay_arrangement_to_be_made_at_Goonj_Goonj_can_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Do_you_want_your_stay_arrangement_to_be_made_at_Goonj_Goonj_can_',
        'label' => 'Do you want your stay arrangement to be made at Goonj? (Goonj can provide basic accommodation) *  Yes',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'do_you_want_your_stay_arrangemen_950',
        'option_group_id.name' => 'Baithak_Do_you_want_your_stay_arrangement_to_be_made_at_Goo',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_A_minimum_participation_fee_of_500_per_person_is_required_to_cov',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'A_minimum_participation_fee_of_500_per_person_is_required_to_cov',
        'label' => 'A minimum participation fee of ₹500 per person is required to cover food, accommodation, and event coordination costs. As we follow a gift economy model, you are welcome to contribute any amount above ₹500 based on your capacity and willingness.',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'a_minimum_participation_fee_of_5_951',
        'option_group_id.name' => 'Baithak_A_minimum_participation_fee_of_500_per_person_is_re',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Baithak_CustomField_Name_of_Organization_Institute',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Baithak',
        'name' => 'Name_of_Organization_Institute',
        'label' => 'Name of Organization/Institute',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'name_of_organization_institute_952',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
