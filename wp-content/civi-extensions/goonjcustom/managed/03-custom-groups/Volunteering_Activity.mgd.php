<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Volunteering_Activity',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Volunteering_Activity',
        'title' => 'Volunteering Activity',
        'extends' => 'Activity',
        'weight' => 13,
        'collapse_adv_display' => TRUE,
        'created_date' => '2024-08-23 16:52:29',
        'extends_entity_column_value:name' => [
          'Volunteering',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Volunteering_Activity_CustomField_Collection_Camp',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Volunteering_Activity',
        'name' => 'Collection_Camp',
        'label' => 'Collection Camp',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'collection_camp_189',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Volunteering_Activity_CustomField_Institution_Collection_Camp',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Volunteering_Activity',
        'name' => 'Institution_Collection_Camp',
        'label' => 'Institution Collection Camp',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'institution_collection_camp_450',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Volunteering_Activity_CustomField_Institution_Goonj_Activities',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Volunteering_Activity',
        'name' => 'Institution_Goonj_Activities',
        'label' => 'Institution Goonj Activities',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'institution_goonj_activities_451',
        'fk_entity' => 'Eck_Collection_Camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Volunteering_Activity_CustomField_Urban_Planned_Visit',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Volunteering_Activity',
        'name' => 'Urban_Planned_Visit',
        'label' => 'Urban Planned Visit',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'urban_planned_visit_640',
        'fk_entity' => 'Eck_Institution_Visit',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Volunteering_Activity_CustomField_Engagement_Intent',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Volunteering_Activity',
        'name' => 'Engagement_Intent',
        'label' => 'Engagement Intent',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'engagement_intent_997',
        'fk_entity' => 'Eck_Engagement_Intent',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
