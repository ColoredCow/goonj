<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Logistics_Communication_Material_sent_to_center',
        'title' => 'Logistics :: Communication Material sent to center',
        'data_type' => 'String',
        'is_reserved' => FALSE,
        'option_value_fields' => [
          'name',
          'label',
          'description',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Dropping_Center_Banner',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Goonj_Logo',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Donation_Box',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Donation Box',
        'value' => '3',
        'name' => 'Donation_Box',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_GBG_Products',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'GBG Products',
        'value' => '4',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Goonj_Profile',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Goonj Profile',
        'value' => '5',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Souveniers',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Souveniers',
        'value' => '6',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Dropping_Center_Poster',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Dropping Center Poster',
        'value' => '7',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Process_Poster',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Process Poster',
        'value' => '8',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'Other',
        'value' => '9',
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
    'name' => 'OptionGroup_Logistics_Communication_Material_sent_to_center_OptionValue_None',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'label' => 'None',
        'value' => '10',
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
    'name' => 'CustomGroup_Logistics',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Logistics',
        'title' => 'Logistics',
        'extends' => 'Eck_Dropping_Center_Meta',
        'weight' => 27,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-10-22 16:03:59',
        'extends_entity_column_value:name' => [
          'Logistics',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Logistics_CustomField_Other_Materials',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Logistics',
        'name' => 'Other_Materials',
        'label' => 'Other Materials',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'other_materials_237',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Logistics_CustomField_Date_of_Communication_Material_Sent',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Logistics',
        'name' => 'Date_of_Communication_Material_Sent',
        'label' => 'Date of Communication Material Sent',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'date_of_communication_material_s_238',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Logistics_CustomField_Communication_Material_sent_to_center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Logistics',
        'name' => 'Communication_Material_sent_to_center',
        'label' => 'Communication Material sent to center',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'communication_material_sent_to_c_264',
        'option_group_id.name' => 'Logistics_Communication_Material_sent_to_center',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
