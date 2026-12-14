<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Institution_Goonj_Activities_Logistics',
        'title' => 'Institution Goonj Activities Logistics',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 64,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-02-13 17:01:42',
        'extends_entity_column_value:name' => [
          'Institution_Goonj_Activities',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_Donation_Box_No',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'Donation_Box_No',
        'label' => 'Donation Box No',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'donation_box_no_693',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_Register_No',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'Register_No',
        'label' => 'Register No',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'register_no_694',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_Books',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'Books',
        'label' => 'Books',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'books_695',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_Goonj_Publications',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'Goonj_Publications',
        'label' => 'Goonj Publications',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'goonj_publications_696',
        'option_group_id.name' => 'Logistics_Coordination_Goonj_Publications',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_GBG_Sale_Items_Taken_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'GBG_Sale_Items_Taken_',
        'label' => 'GBG Sale Items Taken?',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'gbg_sale_items_taken__697',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Institution_Goonj_Activities_Logistics_CustomField_Self_Managed_by_Institution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Institution_Goonj_Activities_Logistics',
        'name' => 'Self_Managed_by_Institution',
        'label' => 'Self Managed by Institution',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'default_value' => '0',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'self_managed_by_institution_698',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
