<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Contact_QR_Code',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contact_QR_Code',
        'title' => 'Contact QR Code',
        'weight' => 5,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-09-02 00:49:38',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Contact_QR_Code_CustomField_QR_Code',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Contact_QR_Code',
        'name' => 'QR_Code',
        'label' => 'QR Code',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'qr_code_215',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
