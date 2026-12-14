<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Coordinator',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Coordinator',
        'title' => 'Coordinator Activity',
        'extends' => 'Activity',
        'weight' => 29,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-10-22 16:49:29',
        'extends_entity_column_value:name' => [
          'Volunteer Coordinator',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Coordinator_CustomField_Dropping_Center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Coordinator',
        'name' => 'Dropping_Center',
        'label' => 'Dropping Center',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'dropping_center_248',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Coordinator_CustomField_Institution_Dropping_Center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Coordinator',
        'name' => 'Institution_Dropping_Center',
        'label' => 'Institution Dropping Center',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'institution_dropping_center_452',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
