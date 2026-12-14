<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'EckEntityType_Goonj_Activity_Attendee_Feedback',
    'entity' => 'EckEntityType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Goonj_Activity_Attendee_Feedback',
        'label' => 'Goonj Activity Attendee Feedback',
        'in_recent' => FALSE,
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
