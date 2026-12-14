<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Contribution_Data',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contribution_Data',
        'title' => 'Contribution Data',
        'extends' => 'Campaign',
        'weight' => 66,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-06-03 15:17:10',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Contribution_Data_CustomField_Total_Contribution_Amount',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Contribution_Data',
        'name' => 'Total_Contribution_Amount',
        'label' => 'Total Contribution Amount',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_contribution_amount_758',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Contribution_Data_CustomField_Total_Number_of_Contributors',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Contribution_Data',
        'name' => 'Total_Number_of_Contributors',
        'label' => 'Total Number of Contributors',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_number_of_contributors_760',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
