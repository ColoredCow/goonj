<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'CustomGroup_Other_Event',
    'entity' => 'CustomGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Other_Event',
        'title' => 'Other Event',
        'extends' => 'Event',
        'weight' => 74,
        'collapse_adv_display' => TRUE,
        'created_date' => '2026-02-24 11:28:30',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
