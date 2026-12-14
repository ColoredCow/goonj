<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Api_Access_Control_Allow_Api_Access',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Api_Access_Control_Allow_Api_Access',
        'title' => 'Api Access Control :: Allow Api Access',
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
    'name' => 'OptionGroup_Api_Access_Control_Allow_Api_Access_OptionValue_Yes',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Api_Access_Control_Allow_Api_Access',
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
    'name' => 'OptionGroup_Api_Access_Control_Allow_Api_Access_OptionValue_No',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Api_Access_Control_Allow_Api_Access',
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
    'name' => 'CustomGroup_Api_Access_Control',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Api_Access_Control',
        'title' => 'Api Access Control',
        'extends' => 'Campaign',
        'weight' => 67,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-06-05 12:43:40',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Api_Access_Control_CustomField_Allow_Api_Access',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Api_Access_Control',
        'name' => 'Allow_Api_Access',
        'label' => 'Allow Api Access',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'allow_api_access_759',
        'option_group_id.name' => 'Api_Access_Control_Allow_Api_Access',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
