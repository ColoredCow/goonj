<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Cheque_Number',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Cheque_Number',
        'title' => 'Cheque Number',
        'extends' => 'Contribution',
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-12-24 12:54:02',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Cheque_Number_CustomField_Bank_Name',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Cheque_Number',
        'name' => 'Bank_Name',
        'label' => 'Bank Name',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'bank_name_845',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Cheque_Number_CustomField_Cheque_Date',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Cheque_Number',
        'name' => 'Cheque_Date',
        'label' => 'Cheque Date',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'cheque_date_846',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
