<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_PAN_Import',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'PAN_Import',
        'title' => 'PAN Import',
        'extends' => 'Contribution',
        'weight' => 78,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-07-21 17:39:34',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_PAN_Import_CustomField_Pending_PAN_Verification',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'PAN_Import',
        'name' => 'Pending_PAN_Verification',
        'label' => 'Pending PAN Verification',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'pending_pan_verification_961',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
