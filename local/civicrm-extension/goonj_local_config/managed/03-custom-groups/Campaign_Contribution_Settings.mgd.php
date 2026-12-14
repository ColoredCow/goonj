<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Campaign_Contribution_Settings_Show_On_Contribution_Page',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Campaign_Contribution_Settings_Show_On_Contribution_Page',
        'title' => 'Campaign Contribution Settings :: Show On Contribution Page',
        'data_type' => 'Int',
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
    'name' => 'OptionGroup_Campaign_Contribution_Settings_Show_On_Contribution_Page_OptionValue_Yes',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Campaign_Contribution_Settings_Show_On_Contribution_Page',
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
    'name' => 'OptionGroup_Campaign_Contribution_Settings_Show_On_Contribution_Page_OptionValue_No',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Campaign_Contribution_Settings_Show_On_Contribution_Page',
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
    'name' => 'CustomGroup_Campaign_Contribution_Settings',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Campaign_Contribution_Settings',
        'title' => 'Campaign Contribution Settings',
        'extends' => 'Campaign',
        'weight' => 75,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-05-05 16:23:13',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Campaign_Contribution_Settings_CustomField_Show_On_Contribution_Page',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Campaign_Contribution_Settings',
        'name' => 'Show_On_Contribution_Page',
        'label' => 'Show On Contribution Page',
        'data_type' => 'Int',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'show_on_contribution_page_915',
        'option_group_id.name' => 'Campaign_Contribution_Settings_Show_On_Contribution_Page',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
