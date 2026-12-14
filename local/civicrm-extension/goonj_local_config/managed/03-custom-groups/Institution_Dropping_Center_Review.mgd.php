<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Institution_Dropping_Center_Review_Initiated_By',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Institution_Dropping_Center_Review_Initiated_By',
        'title' => 'Institution Dropping Center Review :: Initiated By',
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
    'name' => 'OptionGroup_Institution_Dropping_Center_Review_Initiated_By_OptionValue_External',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Institution_Dropping_Center_Review_Initiated_By',
        'label' => 'External',
        'value' => '1',
        'name' => 'External',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Institution_Dropping_Center_Review_Initiated_By_OptionValue_Goonj',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Institution_Dropping_Center_Review_Initiated_By',
        'label' => 'Goonj',
        'value' => '2',
        'name' => 'Goonj',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Institution_Dropping_Center_Review',
        'title' => 'Institution Dropping Center Review',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 41,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 14:31:02',
        'extends_entity_column_value:name' => [
          'Institution_Dropping_Center',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review_CustomField_Goonj_Office',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Review',
        'name' => 'Goonj_Office',
        'label' => 'Goonj Office',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'goonj_office_425',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review_CustomField_Coordinating_POC',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Review',
        'name' => 'Coordinating_POC',
        'label' => 'Coordinating POC',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'coordinating_poc_426',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review_CustomField_Are_the_details_confirmed_with_the_Institution_POC_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Review',
        'name' => 'Are_the_details_confirmed_with_the_Institution_POC_',
        'label' => 'Are the details confirmed with the Institution POC?',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'are_the_details_confirmed_with_t_427',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review_CustomField_Initiated_By',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Review',
        'name' => 'Initiated_By',
        'label' => 'Initiated By',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'initiated_by_428',
        'option_group_id.name' => 'Institution_Dropping_Center_Review_Initiated_By',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Review_CustomField_Send_Authorization_Email',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Review',
        'name' => 'Send_Authorization_Email',
        'label' => 'Send Authorization Email',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'send_authorization_email_429',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
