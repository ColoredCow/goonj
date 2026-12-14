<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Event_QR',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Event_QR',
        'title' => 'Event QR',
        'extends' => 'Event',
        'collapse_display' => TRUE,
        'weight' => 48,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 17:29:33',
        'extends_entity_column_value:name' => [
          'Volunteer Meet',
          'Chaupal',
          'Sanjha Meet',
          'Baithak',
          'Maitree',
          'Menstrual Hygiene Day',
          'Jagriti Yatra',
          'Corporate meet',
          'Teachers Meet',
          'Rural Planned Visit',
          'Workshop',
          'Conference',
          'Exhibition',
          'Fundraiser',
          'Pratibimb',
          'Walkathon',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Event_QR_CustomField_QR_Code',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Event_QR',
        'name' => 'QR_Code',
        'label' => 'QR Code',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'qr_code_474',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Event_QR_CustomField_QR_Code_For_Poster',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Event_QR',
        'name' => 'QR_Code_For_Poster',
        'label' => 'QR Code For Poster',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'qr_code_for_poster_804',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
