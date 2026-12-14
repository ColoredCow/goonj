<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_DPDP_Consent_Consent_Given',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'DPDP_Consent_Consent_Given',
        'title' => 'DPDP Consent :: Consent Given',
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
    'name' => 'OptionGroup_DPDP_Consent_Age_18_Declared',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'DPDP_Consent_Age_18_Declared',
        'title' => 'DPDP Consent :: Age 18+ Declared',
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
    'name' => 'OptionGroup_DPDP_Consent_Consent_Given_OptionValue_By_filling_out_and_submitting_t',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'DPDP_Consent_Consent_Given',
        'label' => 'By filling out and submitting this form, you hereby confirm that you have read and understood this privacy notice and are providing consent as per the DPDP Act.',
        'value' => '1',
        'name' => 'By_filling_out_and_submitting_t',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_DPDP_Consent_Age_18_Declared_OptionValue_I_confirm_I_am_18_years_or_olde',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'DPDP_Consent_Age_18_Declared',
        'label' => 'I confirm I am 18 years or older',
        'value' => '1',
        'name' => 'I_confirm_I_am_18_years_or_olde',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_DPDP_Consent',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'DPDP_Consent',
        'title' => 'DPDP Consent',
        'weight' => 80,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-10-01 10:27:12',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_DPDP_Consent_CustomField_Consent_Given',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'DPDP_Consent',
        'name' => 'Consent_Given',
        'label' => 'Consent Given',
        'html_type' => 'CheckBox',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'consent_given_1007',
        'option_group_id.name' => 'DPDP_Consent_Consent_Given',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_DPDP_Consent_CustomField_Age_18_Declared',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'DPDP_Consent',
        'name' => 'Age_18_Declared',
        'label' => 'Age 18+ Declared',
        'html_type' => 'CheckBox',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'age_18_declared_1008',
        'option_group_id.name' => 'DPDP_Consent_Age_18_Declared',
        'serialize' => 1,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_DPDP_Consent_CustomField_Consent_Date',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'DPDP_Consent',
        'name' => 'Consent_Date',
        'label' => 'Consent Date',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'consent_date_1009',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_DPDP_Consent_CustomField_Consent_Proof',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'DPDP_Consent',
        'name' => 'Consent_Proof',
        'label' => 'Consent Proof',
        'data_type' => 'File',
        'html_type' => 'File',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'consent_proof_1010',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
