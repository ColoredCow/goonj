<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Acknowledgement_For_Logistics',
        'title' => 'Acknowledgement For Logistics',
        'extends' => 'Eck_Collection_Source_Vehicle_Dispatch',
        'weight' => 19,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-09-30 19:55:13',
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
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Verified_By',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Verified_By',
        'label' => 'Verified By',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'verified_by_150',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Filled_by',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Filled_by',
        'label' => 'Filled by',
        'data_type' => 'ContactReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'filled_by_151',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Remark',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Remark',
        'label' => 'Remark',
        'data_type' => 'Memo',
        'html_type' => 'TextArea',
        'attributes' => 'rows=4, cols=60',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'remark_152',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_No_of_bags_received_at_PU_Office',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'No_of_bags_received_at_PU_Office',
        'label' => 'No. of bags received at PU/Office',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'no_of_bags_received_at_pu_office_712',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Contribution_Date',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Contribution_Date',
        'label' => 'Contribution Date',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'time_format' => 1,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'contribution_date_739',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Acknowledgement_Receipt',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Acknowledgement_Receipt',
        'label' => 'Acknowledgement Receipt',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'acknowledgement_receipt_757',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Acknowledgement_For_Logistics_CustomField_Ack_Email_Sent',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Acknowledgement_For_Logistics',
        'name' => 'Ack_Email_Sent',
        'label' => 'Ack Email Sent',
        'data_type' => 'Boolean',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'ack_email_sent_901',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
