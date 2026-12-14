<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Dropping_Center_Meta',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Dropping_Center_Meta',
        'title' => 'Dropping Center Meta',
        'extends' => 'Eck_Dropping_Center_Meta',
        'weight' => 23,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-10-22 15:56:13',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Meta_CustomField_Dropping_Center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Meta',
        'name' => 'Dropping_Center',
        'label' => 'Dropping Center',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'dropping_center_221',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Meta_CustomField_Institution_Dropping_Center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Meta',
        'name' => 'Institution_Dropping_Center',
        'label' => 'Institution Dropping Center',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'institution_dropping_center_621',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
