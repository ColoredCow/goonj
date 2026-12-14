<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'title' => 'Rural Planned Visit Logistics :: Material to be Taken',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Dropping_Center_Banner',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Dropping Center Banner',
        'value' => '1',
        'name' => 'Dropping_Center_Banner',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Goonj_Logo',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Goonj Logo',
        'value' => '2',
        'name' => 'Goonj_Logo',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_GBG_Products',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'GBG Products',
        'value' => '3',
        'name' => 'GBG_Products',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Goonj_Profile',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Goonj Profile',
        'value' => '4',
        'name' => 'Goonj_Profile',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Souveniers',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Souveniers',
        'value' => '5',
        'name' => 'Souveniers',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Dropping_Center_Poster',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Dropping Center Poster',
        'value' => '6',
        'name' => 'Dropping_Center_Poster',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Process_Poster',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'Process Poster',
        'value' => '7',
        'name' => 'Process_Poster',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Logistics_Material_to_be_Taken_OptionValue_None',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
        'label' => 'None',
        'value' => '9',
        'name' => 'None',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_Logistics',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit_Logistics',
        'title' => 'Rural Planned Visit Logistics',
        'extends' => 'Event',
        'collapse_display' => TRUE,
        'weight' => 56,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 18:03:34',
        'extends_entity_column_value:name' => [
          'Rural Planned Visit',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_Logistics_CustomField_Material_to_be_Taken',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit_Logistics',
        'name' => 'Material_to_be_Taken',
        'label' => 'Material to be Taken',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'material_to_be_taken_533',
        'option_group_id.name' => 'Rural_Planned_Visit_Logistics_Material_to_be_Taken',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
