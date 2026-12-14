<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Source_Tracking',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Source_Tracking',
        'title' => 'Source Tracking',
        'weight' => 6,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-08-14 11:05:36',
        'is_public' => FALSE,
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Source_Tracking_CustomField_Medium',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Source_Tracking',
        'name' => 'Medium',
        'label' => 'Medium',
        'html_type' => 'Text',
        'is_active' => FALSE,
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'medium_95',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Source_Tracking_CustomField_Event',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Source_Tracking',
        'name' => 'Event',
        'label' => 'Event',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'is_active' => FALSE,
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'event_96',
        'fk_entity' => 'Event',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Source_Tracking_CustomField_LinkedIn_Profile_Link',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Source_Tracking',
        'name' => 'LinkedIn_Profile_Link',
        'label' => 'LinkedIn Profile Link',
        'html_type' => 'Text',
        'text_length' => 1000,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'linkedin_profile_link_753',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
