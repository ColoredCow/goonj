<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Wire_Transfer',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Wire_Transfer',
        'title' => 'Wire Transfer',
        'extends' => 'Contribution',
        'weight' => 2,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-12-24 12:54:59',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Wire_Transfer_CustomField_Transaction_Id',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Wire_Transfer',
        'name' => 'Transaction_Id',
        'label' => 'Transaction Id',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'transaction_id_847',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Wire_Transfer_CustomField_Transfer_Date',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Wire_Transfer',
        'name' => 'Transfer_Date',
        'label' => 'Transfer Date',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'transfer_date_848',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
