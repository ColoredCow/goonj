<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Camp_Institution_Data',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Camp_Institution_Data',
        'title' => 'Camp Institution Data',
        'extends' => 'Eck_Collection_Source_Vehicle_Dispatch',
        'weight' => 39,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 14:22:44',
        'extends_entity_column_value:name' => [
          'Vehicle_Dispatch',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Camp_Institution_Data_CustomField_Name_of_the_institution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Camp_Institution_Data',
        'name' => 'Name_of_the_institution',
        'label' => 'Name of the institution',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'name_of_the_institution_390',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Camp_Institution_Data_CustomField_Address',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Camp_Institution_Data',
        'name' => 'Address',
        'label' => 'Address',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'address_392',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Camp_Institution_Data_CustomField_Email',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Camp_Institution_Data',
        'name' => 'Email',
        'label' => 'Email',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'email_393',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Camp_Institution_Data_CustomField_Contact_Number',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Camp_Institution_Data',
        'name' => 'Contact_Number',
        'label' => 'Contact Number',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'contact_number_394',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
