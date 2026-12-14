<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Office_Address_History',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Office_Address_History',
        'title' => 'Office Address History',
        'extends' => 'Organization',
        'style' => 'Tab with table',
        'help_pre' => '<p>When this office moves, first add its old address and the last date it was used here, then update the office address. Material receipts for contributions received on or before that date show the old address as the Contribution Venue.</p>',
        'weight' => 81,
        'is_multiple' => TRUE,
        'created_date' => '2026-12-14 15:19:21',
        'extends_entity_column_value:name' => [
          'Goonj_Office',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Office_Address_History_CustomField_Old_Address',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Office_Address_History',
        'name' => 'Old_Address',
        'label' => 'Old Address',
        'html_type' => 'Text',
        'is_required' => TRUE,
        'help_post' => 'Copy the office\'s Street Address exactly as it was before the move. Receipts print this as the Contribution Venue.',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'old_address_1024',
        'in_selector' => TRUE,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Office_Address_History_CustomField_Used_Until',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Office_Address_History',
        'name' => 'Used_Until',
        'label' => 'Used Until',
        'data_type' => 'Date',
        'html_type' => 'Select Date',
        'is_required' => TRUE,
        'help_post' => 'The last date this old address was in use. Contributions received on or before this date show the old address.',
        'text_length' => 255,
        'date_format' => 'dd/mm/yy',
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'used_until_1025',
        'in_selector' => TRUE,
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
