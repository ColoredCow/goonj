<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Chapter_Contact_Group_Use_Case',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Chapter_Contact_Group_Use_Case',
        'title' => 'Chapter Contact Group :: Use Case',
        'data_type' => 'String',
        'is_reserved' => FALSE,
        'option_value_fields' => [
          'name',
          'label',
          'description',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Chapter_Contact_Group_Use_Case_OptionValue_None',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Chapter_Contact_Group_Use_Case',
        'label' => 'None',
        'value' => 'none',
        'name' => 'None',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Chapter_Contact_Group_Use_Case_OptionValue_Chapter_Contacts',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Chapter_Contact_Group_Use_Case',
        'label' => 'Chapter Contacts',
        'value' => 'chapter-contacts',
        'name' => 'Chapter_Contacts',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Chapter_Contact_Group_Use_Case_OptionValue_Chapter_Team',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Chapter_Contact_Group_Use_Case',
        'label' => 'Chapter Team',
        'value' => 'chapter-team',
        'name' => 'Chapter_Team',
        'description' => '',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Chapter_Contact_Group',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Chapter_Contact_Group',
        'title' => 'Chapter Contact Group',
        'extends' => 'Group',
        'collapse_display' => TRUE,
        'weight' => 3,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-09-05 19:59:25',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Chapter_Contact_Group_CustomField_Contact_Catchment',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Chapter_Contact_Group',
        'name' => 'Contact_Catchment',
        'label' => 'Contact Catchment',
        'data_type' => 'StateProvince',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'contact_catchment_258',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Chapter_Contact_Group_CustomField_Use_Case',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Chapter_Contact_Group',
        'name' => 'Use_Case',
        'label' => 'Use Case',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'use_case_259',
        'option_group_id.name' => 'Chapter_Contact_Group_Use_Case',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Chapter_Contact_Group_CustomField_Fallback_Chapter',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Chapter_Contact_Group',
        'name' => 'Fallback_Chapter',
        'label' => 'Fallback Chapter',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'default_value' => '0',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'fallback_chapter_263',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Chapter_Contact_Group_CustomField_States_controlled',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Chapter_Contact_Group',
        'name' => 'States_controlled',
        'label' => 'States controlled',
        'data_type' => 'StateProvince',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'states_controlled_132',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
