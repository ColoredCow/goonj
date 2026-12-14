<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Events_Feedback',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Events_Feedback',
        'title' => 'Events Feedback',
        'extends' => 'Activity',
        'collapse_display' => TRUE,
        'weight' => 61,
        'collapse_adv_display' => TRUE,
        'created_date' => '2025-02-06 21:40:06',
        'is_public' => FALSE,
        'extends_entity_column_value:name' => [
          'Event Feedbacks',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Events_Feedback_CustomField_Please_rate_your_experience_in_attending_the_event',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Events_Feedback',
        'name' => 'Please_rate_your_experience_in_attending_the_event',
        'label' => 'Please rate your experience in attending the event',
        'html_type' => 'Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'please_rate_your_experience_in_a_626',
        'option_group_id.name' => 'Volunteer_Camp_Feedback_Give_Rating_to_your_camp',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Events_Feedback_CustomField_Please_share_your_feedback_regarding_the_event',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Events_Feedback',
        'name' => 'Please_share_your_feedback_regarding_the_event',
        'label' => 'Please share your feedback regarding the event',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'please_share_your_feedback_regar_627',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Events_Feedback_CustomField_Event',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Events_Feedback',
        'name' => 'Event',
        'label' => 'Event',
        'data_type' => 'EntityReference',
        'html_type' => 'Autocomplete-Select',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'event_628',
        'fk_entity' => 'Event',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Events_Feedback_CustomField_What_was_the_most_meaningful_part_of_this_engagement_for_you_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Events_Feedback',
        'name' => 'What_was_the_most_meaningful_part_of_this_engagement_for_you_',
        'label' => 'What was the most meaningful part of this engagement for you?',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'what_was_the_most_meaningful_par_629',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
  [
    'name' => 'CustomGroup_Events_Feedback_CustomField_How_did_this_engagement_make_you_feel_and_why_',
    'entity' => 'CustomField',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'Events_Feedback',
        'name' => 'How_did_this_engagement_make_you_feel_and_why_',
        'label' => 'How did this engagement make you feel, and why?',
        'html_type' => 'Text',
        'text_length' => 255,
        'note_columns' => 60,
        'note_rows' => 4,
        'column_name' => 'how_did_this_engagement_make_you_630',
      ],
      'match' => [
        'name',
        'custom_group_id',
      ],
    ],
  ],
];
