<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Category_Of_Institution_Education_Institute',
        'title' => 'Category Of Institution :: Education Institute',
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
    'name' => 'OptionGroup_Category_Of_Institution_Corporate',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Category_Of_Institution_Corporate',
        'title' => 'Category Of Institution :: Corporate',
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
    'name' => 'OptionGroup_Category_Of_Institution_Associations',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Category_Of_Institution_Associations',
        'title' => 'Category Of Institution :: Associations',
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
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute_OptionValue_School',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
        'label' => 'School',
        'value' => '1',
        'name' => 'School',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute_OptionValue_Collage_University',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
        'label' => 'College/University',
        'value' => '2',
        'name' => 'Collage_University',
        'description' => '',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute_OptionValue_Institution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
        'label' => 'Institution',
        'value' => '3',
        'name' => 'Institution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute_OptionValue_Tuition_Centers_Classes',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
        'label' => 'Tuition Centers/Classes',
        'value' => '4',
        'name' => 'Tuition_Centers_Classes',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Education_Institute_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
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
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Hotel',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Hotel',
        'value' => '1',
        'name' => 'Hotel',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Media',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Media',
        'value' => '2',
        'name' => 'Media',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Transport',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Transport',
        'value' => '3',
        'name' => 'Transport',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Banking_and_finance',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Banking and finance',
        'value' => '4',
        'name' => 'Banking_and_finance',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_IT',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'IT',
        'value' => '5',
        'name' => 'IT',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Pharmaceutical',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Pharmaceutical',
        'value' => '6',
        'name' => 'Pharmaceutical',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Manufacturer',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Manufacturer',
        'value' => '7',
        'name' => 'Manufacturer',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Retailer',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Retailer',
        'value' => '9',
        'name' => 'Retailer',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_FMCG',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'FMCG',
        'value' => '10',
        'name' => 'FMCG',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Corporate_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
        'label' => 'Other',
        'value' => '8',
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
    'name' => 'OptionGroup_Category_Of_Institution_Associations_OptionValue_RWA',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Associations',
        'label' => 'RWA',
        'value' => '1',
        'name' => 'RWA',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Associations_OptionValue_Clubs',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Associations',
        'label' => 'Clubs',
        'value' => '2',
        'name' => 'Clubs',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Category_Of_Institution_Associations_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Category_Of_Institution_Associations',
        'label' => 'Other',
        'value' => '3',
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
    'name' => 'CustomGroup_Category_Of_Institution',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Category_Of_Institution',
        'title' => 'Category Of Institution',
        'extends' => 'Organization',
        'weight' => 32,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 13:49:31',
        'extends_entity_column_value:name' => [
          'Institute',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Category_Of_Institution_CustomField_Education_Institute',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Category_Of_Institution',
        'name' => 'Education_Institute',
        'label' => 'Education Institute',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'education_institute_312',
        'option_group_id.name' => 'Category_Of_Institution_Education_Institute',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Category_Of_Institution_CustomField_Corporate',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Category_Of_Institution',
        'name' => 'Corporate',
        'label' => 'Corporate',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'corporate_313',
        'option_group_id.name' => 'Category_Of_Institution_Corporate',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Category_Of_Institution_CustomField_Associations',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Category_Of_Institution',
        'name' => 'Associations',
        'label' => 'Associations',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'associations_314',
        'option_group_id.name' => 'Category_Of_Institution_Associations',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
