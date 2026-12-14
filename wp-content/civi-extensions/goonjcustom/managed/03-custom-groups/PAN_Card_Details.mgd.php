<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_PAN_Card_Details_PAN_Verification_Status',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'PAN_Card_Details_PAN_Verification_Status',
        'title' => 'PAN Card Details :: PAN Verification Status',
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
    'name' => 'OptionGroup_PAN_Card_Details_PAN_API_Status',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'PAN_Card_Details_PAN_API_Status',
        'title' => 'PAN Card Details :: PAN API Status',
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
    'name' => 'OptionGroup_PAN_Card_Details_PAN_Verification_Status_OptionValue_Not_Verified',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'PAN_Card_Details_PAN_Verification_Status',
        'label' => 'Not Verified',
        'value' => '1',
        'name' => 'Not_Verified',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_PAN_Card_Details_PAN_Verification_Status_OptionValue_Verified',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'PAN_Card_Details_PAN_Verification_Status',
        'label' => 'Verified',
        'value' => '2',
        'name' => 'Verified',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_PAN_Card_Details_PAN_API_Status_OptionValue_Not_Called',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'PAN_Card_Details_PAN_API_Status',
        'label' => 'Not Called',
        'value' => '1',
        'name' => 'Not_Called',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_PAN_Card_Details_PAN_API_Status_OptionValue_Called',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'PAN_Card_Details_PAN_API_Status',
        'label' => 'Called',
        'value' => '2',
        'name' => 'Called',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_PAN_Card_Details',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'PAN_Card_Details',
        'title' => 'PAN Card Details',
        'weight' => 76,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-05-26 13:07:13',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_PAN_Card_Details_CustomField_PAN_Card_Number',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'PAN_Card_Details',
        'name' => 'PAN_Card_Number',
        'label' => 'PAN Card Number',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'pan_card_number_916',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_PAN_Card_Details_CustomField_PAN_Verification_Status',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'PAN_Card_Details',
        'name' => 'PAN_Verification_Status',
        'label' => 'PAN Verification Status',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'pan_verification_status_917',
        'option_group_id.name' => 'PAN_Card_Details_PAN_Verification_Status',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_PAN_Card_Details_CustomField_PAN_API_Status',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'PAN_Card_Details',
        'name' => 'PAN_API_Status',
        'label' => 'PAN API Status',
        'html_type' => 'Radio',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'pan_api_status_918',
        'option_group_id.name' => 'PAN_Card_Details_PAN_API_Status',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
