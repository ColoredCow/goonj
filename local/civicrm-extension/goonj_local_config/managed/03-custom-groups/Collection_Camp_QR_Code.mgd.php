<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Collection_Camp_QR_Code',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Collection_Camp_QR_Code',
        'title' => 'QR Code',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 15,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-09-05 17:51:13',
        'extends_entity_column_value:name' => [
          'Collection_Camp',
          'Dropping_Center',
          'Goonj_Activities',
          'Institution_Collection_Camp',
          'Institution_Dropping_Center',
          'Institution_Goonj_Activities',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Collection_Camp_QR_Code_CustomField_QR_Code',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Collection_Camp_QR_Code',
        'name' => 'QR_Code',
        'label' => 'QR Code',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'qr_code_256',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Collection_Camp_QR_Code_CustomField_QR_Code_For_Poster',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Collection_Camp_QR_Code',
        'name' => 'QR_Code_For_Poster',
        'label' => 'QR Code For Poster',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'qr_code_for_poster_803',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
