<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Testing_Type_of_Institution',
        'title' => 'Testing :: Type of Institution',
        'data_type' => 'String',
        'is_reserved' => FALSE,
        'option_value_fields' => [
          'name',
          'label',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution_OptionValue_Corporate',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Testing_Type_of_Institution',
        'label' => 'Corporate',
        'value' => '1',
        'name' => 'Corporate',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution_OptionValue_Foundation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Testing_Type_of_Institution',
        'label' => 'Foundation',
        'value' => '2',
        'name' => 'Foundation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution_OptionValue_Educational_Institute',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Testing_Type_of_Institution',
        'label' => 'Educational Institute',
        'value' => '3',
        'name' => 'Educational_Institute',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution_OptionValue_Association',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Testing_Type_of_Institution',
        'label' => 'Association',
        'value' => '4',
        'name' => 'Association',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Testing_Type_of_Institution_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Testing_Type_of_Institution',
        'label' => 'Other',
        'value' => '5',
        'name' => 'Other',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Testing',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Testing',
        'title' => 'Testing',
        'extends' => 'Organization',
        'weight' => 72,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-12-25 11:57:43',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Testing_CustomField_Type_of_Institution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Testing',
        'name' => 'Type_of_Institution',
        'label' => 'Type of Institution',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'type_of_institution_858',
        'option_group_id.name' => 'Testing_Type_of_Institution',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
