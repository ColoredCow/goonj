<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Core_Contribution_Details',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Core_Contribution_Details',
        'title' => 'Footfall & Contribution Details',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 68,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-07-04 17:54:18',
        'extends_entity_column_value:name' => [
          'Collection_Camp',
          'Dropping_Center',
          'Institution_Collection_Camp',
          'Goonj_Activities',
          'Institution_Dropping_Center',
          'Institution_Goonj_Activities',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Number_of_unique_contributors',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Number_of_unique_contributors',
        'label' => 'Total Number of unique contributors',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'number_of_unique_contributors_768',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Number_of_unique_material_contributors',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Number_of_unique_material_contributors',
        'label' => 'Total Number of unique material contributors',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'number_of_unique_material_contri_769',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Number_of_unique_monetary_contributors',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Number_of_unique_monetary_contributors',
        'label' => 'Total Number of unique monetary contributors',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'number_of_unique_monetary_contri_770',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Total_online_monetary_contributions',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Total_online_monetary_contributions',
        'label' => 'Total online monetary contributions',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_online_monetary_contributi_771',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Total_cash_cheque_monetary_contributions',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Total_cash_cheque_monetary_contributions',
        'label' => 'Total cash/cheque monetary contributions',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_cash_cheque_monetary_contr_772',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Core_Contribution_Details_CustomField_Total_Other_Monetary_Contributions',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Core_Contribution_Details',
        'name' => 'Total_Other_Monetary_Contributions',
        'label' => 'Total Other Monetary Contributions',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_other_monetary_contributio_1017',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
