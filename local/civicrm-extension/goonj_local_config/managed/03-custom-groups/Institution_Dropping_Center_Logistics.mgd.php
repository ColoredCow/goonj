<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Logistics',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Institution_Dropping_Center_Logistics',
        'title' => 'Institution Dropping Center Logistics',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 42,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 14:32:11',
        'extends_entity_column_value:name' => [
          'Institution_Dropping_Center',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Logistics_CustomField_Self_Managed_by_Institution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Logistics',
        'name' => 'Self_Managed_by_Institution',
        'label' => 'Self Managed by Institution',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'self_managed_by_institution_430',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Dropping_Center_Logistics_CustomField_Camp_to_be_attended_by',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Dropping_Center_Logistics',
        'name' => 'Camp_to_be_attended_by',
        'label' => 'Camp to be attended by',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'camp_to_be_attended_by_431',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
