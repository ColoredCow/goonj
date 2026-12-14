<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Dropping_Center_Outcome',
        'title' => 'Dropping Center Outcome',
        'extends' => 'Eck_Collection_Camp',
        'weight' => 28,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-10-22 16:35:28',
        'extends_entity_column_value:name' => [
          'Dropping_Center',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Online_Monetary_Contribution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Online_Monetary_Contribution',
        'label' => 'Online Monetary Contribution',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'online_monetary_contribution_242',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Cash_Contribution',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Cash_Contribution',
        'label' => 'Cash Contribution',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'cash_contribution_243',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Product_Sale_Amount_GBG_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Product_Sale_Amount_GBG_',
        'label' => 'Product Sale Amount (GBG)',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'product_sale_amount_gbg__244',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Total_no_of_vehicle_material_collected',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Total_no_of_vehicle_material_collected',
        'label' => 'Total no. of vehicle material collected',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_no_of_vehicle_material_col_245',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Total_no_of_bags_received_from_center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Total_no_of_bags_received_from_center',
        'label' => 'Total no. of bags received from center',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'total_no_of_bags_received_from_c_246',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Dropping_Center_Outcome_CustomField_Footfall_at_the_center',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Dropping_Center_Outcome',
        'name' => 'Footfall_at_the_center',
        'label' => 'Footfall at the center',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'footfall_at_the_center_247',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
