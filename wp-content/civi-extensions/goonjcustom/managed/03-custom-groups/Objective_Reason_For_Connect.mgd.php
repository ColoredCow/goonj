<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect_Corporate',
        'title' => 'Objective Reason For Connect :: Corporate',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'title' => 'Objective Reason For Connect :: Educational Institutes',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect_Associations',
        'title' => 'Objective Reason For Connect :: Associations',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect_Foundation',
        'title' => 'Objective Reason For Connect :: Foundation',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect_Other',
        'title' => 'Objective Reason For Connect :: Other',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Collection_Camp_Drive',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Sharing Camp/Drive',
        'value' => '1',
        'name' => 'Collection_Camp_Drive',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Dropping_Center',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Dropping Center',
        'value' => '12',
        'name' => 'Dropping_Center',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Material_Contribution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Material Contribution',
        'value' => '2',
        'name' => 'Material_Contribution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Co_branded_Bampaign',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Co-branded Campaign',
        'value' => '13',
        'name' => 'Co_branded_Bampaign',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Bulk_Material',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Bulk Material',
        'value' => '3',
        'name' => 'Bulk_Material',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Employee_Giving',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Employee Giving',
        'value' => '4',
        'name' => 'Employee_Giving',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_CSR_Funding',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'CSR Funding',
        'value' => '5',
        'name' => 'CSR_Funding',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Monetary_Contribution_Donation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Monetary Contribution/Donation',
        'value' => '6',
        'name' => 'Monetary_Contribution_Donation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Employee_Engagement',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Employee Engagement',
        'value' => '7',
        'name' => 'Employee_Engagement',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Visit',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Visit',
        'value' => '8',
        'name' => 'Visit',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Upcycled_Product_Stall_GBG_Stal',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Upcycled Product Stall (GBG Stall)',
        'value' => '9',
        'name' => 'Upcycled_Product_Stall_GBG_Stal',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Menstrual_Hygenie_Dialogue_CTB_',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Menstrual Hygenie Dialogue (CTB)',
        'value' => '10',
        'name' => 'Menstrual_Hygenie_Dialogue_CTB_',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Corporate_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'label' => 'Other',
        'value' => '11',
        'name' => 'Other',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Collection_Camp_Drive',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Sharing Camp/Drive',
        'value' => '1',
        'name' => 'Collection_Camp_Drive',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Dropping_Center',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Dropping Center',
        'value' => '13',
        'name' => 'Dropping_Center',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Sessions',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Sessions',
        'value' => '2',
        'name' => 'Sessions',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Monetary_Contribution_Donation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Monetary Contribution/Donation',
        'value' => '3',
        'name' => 'Monetary_Contribution_Donation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Visit',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Visit',
        'value' => '4',
        'name' => 'Visit',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Student_Engagement',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Student Engagement',
        'value' => '5',
        'name' => 'Student_Engagement',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Material_Contribution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Material Contribution',
        'value' => '6',
        'name' => 'Material_Contribution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Book_Fair',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Book Fair',
        'value' => '7',
        'name' => 'Book_Fair',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Upcycled_Product_Stall_GBG_Stal',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Upcycled Product Stall (GBG Stall)',
        'value' => '8',
        'name' => 'Upcycled_Product_Stall_GBG_Stal',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Menstrual_Hygenie_Dialogue_CTB_',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Menstrual Hygenie Dialogue (CTB)',
        'value' => '9',
        'name' => 'Menstrual_Hygenie_Dialogue_CTB_',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Knowing_Goonj_Session',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Knowing Goonj Session',
        'value' => '10',
        'name' => 'Knowing_Goonj_Session',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Goonj_Disaster_Photo_Exhibition',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Goonj Disaster Photo Exhibition',
        'value' => '11',
        'name' => 'Goonj_Disaster_Photo_Exhibition',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Educational_Institutes_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'label' => 'Other',
        'value' => '12',
        'name' => 'Other',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Collection_Camp_Drive',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Sharing Camp/Drive',
        'value' => '1',
        'name' => 'Collection_Camp_Drive',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Dropping_Center',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Dropping Center',
        'value' => '11',
        'name' => 'Dropping_Center',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Material_Contribution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Material Contribution',
        'value' => '2',
        'name' => 'Material_Contribution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Monetary_Contribution_Donation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Monetary Contribution/Donation',
        'value' => '3',
        'name' => 'Monetary_Contribution_Donation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Visit',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Visit',
        'value' => '4',
        'name' => 'Visit',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Book_Fair',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Book Fair',
        'value' => '5',
        'name' => 'Book_Fair',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Upcycled_Product_Stall_GBG_Stal',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Upcycled Product Stall (GBG Stall)',
        'value' => '6',
        'name' => 'Upcycled_Product_Stall_GBG_Stal',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Menstrual_Hygenie_Dialogue_CTB_',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Menstrual Hygenie Dialogue (CTB)',
        'value' => '7',
        'name' => 'Menstrual_Hygenie_Dialogue_CTB_',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Knowing_Goonj_Session',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Knowing Goonj Session',
        'value' => '8',
        'name' => 'Knowing_Goonj_Session',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Goonj_Disaster_Photo_Exhibition',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Goonj Disaster Photo Exhibition',
        'value' => '9',
        'name' => 'Goonj_Disaster_Photo_Exhibition',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Associations_OptionValue_Others',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'label' => 'Others',
        'value' => '10',
        'name' => 'Others',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Collection_Camp_Drive',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Sharing Camp/Drive',
        'value' => '1',
        'name' => 'Collection_Camp_Drive',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Dropping_Center',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Dropping Center',
        'value' => '14',
        'name' => 'Dropping_Center',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Material_Contribution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Material Contribution',
        'value' => '2',
        'name' => 'Material_Contribution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Bulk_Material',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Bulk Material',
        'value' => '3',
        'name' => 'Bulk_Material',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Employee_Giving',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Employee Giving',
        'value' => '4',
        'name' => 'Employee_Giving',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Monetary_Contribution_Donation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Monetary Contribution/Donation',
        'value' => '5',
        'name' => 'Monetary_Contribution_Donation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Employee_Engagement',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Employee Engagement',
        'value' => '6',
        'name' => 'Employee_Engagement',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Visit',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Visit',
        'value' => '7',
        'name' => 'Visit',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Upcycled_Product_Stall_GBG_Stal',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Upcycled Product Stall (GBG Stall)',
        'value' => '8',
        'name' => 'Upcycled_Product_Stall_GBG_Stal',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Menstrual_Hygenie_Dialogue_CTB_',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Menstrual Hygenie Dialogue (CTB)',
        'value' => '9',
        'name' => 'Menstrual_Hygenie_Dialogue_CTB_',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Book_Fair',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Book Fair',
        'value' => '10',
        'name' => 'Book_Fair',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Knowing_Goonj_Session',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Knowing Goonj Session',
        'value' => '11',
        'name' => 'Knowing_Goonj_Session',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Goonj_Disaster_Photo_Exhibition',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Goonj Disaster Photo Exhibition',
        'value' => '12',
        'name' => 'Goonj_Disaster_Photo_Exhibition',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Foundation_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'label' => 'Other',
        'value' => '13',
        'name' => 'Other',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Collection_Camp_Drive',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Sharing Camp/Drive',
        'value' => '1',
        'name' => 'Collection_Camp_Drive',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Dropping_Center',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Dropping Center',
        'value' => '14',
        'name' => 'Dropping_Center',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Material_Contribution',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Material Contribution',
        'value' => '2',
        'name' => 'Material_Contribution',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Bulk_Material',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Bulk Material',
        'value' => '3',
        'name' => 'Bulk_Material',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Employee_Giving',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Employee Giving',
        'value' => '4',
        'name' => 'Employee_Giving',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Monetary_Contribution_Donation',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Monetary Contribution/Donation',
        'value' => '5',
        'name' => 'Monetary_Contribution_Donation',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Employee_Engagement',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Employee Engagement',
        'value' => '6',
        'name' => 'Employee_Engagement',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Visit',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Visit',
        'value' => '7',
        'name' => 'Visit',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Upcycled_Product_Stall_GBG_Stal',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Upcycled Product Stall (GBG Stall)',
        'value' => '8',
        'name' => 'Upcycled_Product_Stall_GBG_Stal',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Menstrual_Hygenie_Dialogue_CTB_',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Menstrual Hygenie Dialogue (CTB)',
        'value' => '9',
        'name' => 'Menstrual_Hygenie_Dialogue_CTB_',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Book_Fair',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Book Fair',
        'value' => '10',
        'name' => 'Book_Fair',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Knowing_Goonj_Session',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Knowing Goonj Session',
        'value' => '11',
        'name' => 'Knowing_Goonj_Session',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Goonj_Disaster_Photo_Exhibition',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Goonj Disaster Photo Exhibition',
        'value' => '12',
        'name' => 'Goonj_Disaster_Photo_Exhibition',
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
    'name' => 'OptionGroup_Objective_Reason_For_Connect_Other_OptionValue_Other',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'label' => 'Other',
        'value' => '13',
        'name' => 'Other',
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
    'name' => 'CustomGroup_Objective_Reason_For_Connect',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Objective_Reason_For_Connect',
        'title' => 'Objective or Reason for Connect',
        'extends' => 'Organization',
        'weight' => 33,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 13:54:49',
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
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Corporate',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Corporate',
        'label' => 'Corporate',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'corporate_315',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Corporate',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Educational_Institutes',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Educational_Institutes',
        'label' => 'Educational Institutes',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'educational_institutes_316',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Educational_Institutes',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Other_Objective',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Other_Objective',
        'label' => 'Other Objective',
        'html_type' => 'Text',
        'text_length' => 500,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'other_objective_317',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Associations',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Associations',
        'label' => 'Associations',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'associations_318',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Foundation',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Foundation',
        'label' => 'Foundation',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'foundation_319',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_NGO',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'NGO',
        'label' => 'NGO',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'ngo_1015',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Foundation',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Other',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Other',
        'label' => 'Other',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'other_320',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Other',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Objective_Reason_For_Connect_CustomField_Government',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Objective_Reason_For_Connect',
        'name' => 'Government',
        'label' => 'Government',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'government_1023',
        'option_group_id.name' => 'Objective_Reason_For_Connect_Associations',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
