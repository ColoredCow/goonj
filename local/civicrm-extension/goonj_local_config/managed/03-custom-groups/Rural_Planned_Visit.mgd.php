<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit_Event_Planned_for',
        'title' => 'Rural Planned Visit :: Event Planned for',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Category',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit_Event_Category',
        'title' => 'Rural Planned Visit :: Event Category',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Status',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit_Status',
        'title' => 'Rural Planned Visit :: Status',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for_OptionValue_Volunteer_Group',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
        'label' => 'Volunteer Group',
        'value' => '1',
        'name' => 'Volunteer_Group',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for_OptionValue_RWA',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
        'label' => 'RWA',
        'value' => '2',
        'name' => 'RWA',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for_OptionValue_Corporate',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
        'label' => 'Corporate',
        'value' => '3',
        'name' => 'Corporate',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for_OptionValue_College_University',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
        'label' => 'College/University',
        'value' => '4',
        'name' => 'College_University',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Planned_for_OptionValue_Others',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
        'label' => 'Others',
        'value' => '5',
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
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Category_OptionValue_Local',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Category',
        'label' => 'Local',
        'value' => '1',
        'name' => 'Local',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Event_Category_OptionValue_National',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Category',
        'label' => 'National',
        'value' => '2',
        'name' => 'National',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Status_OptionValue_Initial',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Status',
        'label' => 'Initial',
        'value' => '1',
        'name' => 'Initial',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Status_OptionValue_Authorized',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Status',
        'label' => 'Authorized',
        'value' => '2',
        'name' => 'Authorized',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Status_OptionValue_Completed',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Status',
        'label' => 'Completed',
        'value' => '3',
        'name' => 'Completed',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'OptionGroup_Rural_Planned_Visit_Status_OptionValue_Aborted',
    'entity' => 'OptionValue',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'Rural_Planned_Visit_Status',
        'label' => 'Aborted',
        'value' => '4',
        'name' => 'Aborted',
      ],
      'match' => [
        'option_group_id',
        'name',
        'value',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Rural_Planned_Visit',
        'title' => 'Rural Planned Visit',
        'extends' => 'Event',
        'weight' => 53,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-01-22 17:39:39',
        'extends_entity_column_value:name' => [
          'Rural Planned Visit',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Event_Planned_for',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Event_Planned_for',
        'label' => 'Event Planned for',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'event_planned_for_497',
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Planned_for',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Other_Details',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Other_Details',
        'label' => 'Other Details',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'other_details_498',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Event_Category',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Event_Category',
        'label' => 'Event Category',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'event_category_499',
        'option_group_id.name' => 'Rural_Planned_Visit_Event_Category',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Goonj_Chapter',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Goonj_Chapter',
        'label' => 'Goonj Chapter',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'goonj_chapter_500',
        'fk_entity' => 'Group',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Goonj_Coordinator',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Goonj_Coordinator',
        'label' => 'Goonj Coordinator',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'goonj_coordinator_501',
        'fk_entity' => 'Contact',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_External_Coordinating_Poc',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'External_Coordinating_Poc',
        'label' => 'External Coordinating Poc',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'external_coordinating_poc_502',
        'fk_entity' => 'Contact',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Number_of_Persons',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Number_of_Persons',
        'label' => 'Number of Persons',
        'data_type' => 'Float',
        'html_type' => 'Text',
        'is_active' => FALSE,
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'number_of_persons_503',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Event_cost_per_Person',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Event_cost_per_Person',
        'label' => 'Event cost per Person',
        'data_type' => 'Float',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'event_cost_per_person_504',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Status',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Status',
        'label' => 'Status',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'status_505',
        'option_group_id.name' => 'Rural_Planned_Visit_Status',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Rural_Planned_Visit_CustomField_Reason_for_Abortion',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Rural_Planned_Visit',
        'name' => 'Reason_for_Abortion',
        'label' => 'Reason for Abortion',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'reason_for_abortion_506',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
