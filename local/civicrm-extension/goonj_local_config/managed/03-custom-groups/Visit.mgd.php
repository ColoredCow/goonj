<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Visit',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Visit',
        'title' => 'Visit',
        'extends' => 'Eck_Dropping_Center_Meta',
        'weight' => 25,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-10-22 16:01:26',
        'extends_entity_column_value:name' => [
          'Visit',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Visit_CustomField_Date_of_Visit',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Visit',
        'name' => 'Date_of_Visit',
        'label' => 'Date of Visit',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'date_of_visit_227',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Visit_CustomField_Visited_by',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Visit',
        'name' => 'Visited_by',
        'label' => 'Visited by',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'visited_by_228',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Visit_CustomField_Feedback_Remark_of_visit',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Visit',
        'name' => 'Feedback_Remark_of_visit',
        'label' => 'Feedback/ Remark of visit',
        'html_type' => 'Text',
        'text_length' => 2000,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'feedback_remark_of_visit_229',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
