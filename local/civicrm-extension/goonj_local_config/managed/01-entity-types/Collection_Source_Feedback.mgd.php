<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'EckEntityType_Collection_Source_Feedback',
    'entity' => 'EckEntityType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Collection_Source_Feedback',
        'label' => 'Collection Source Feedback',
        'in_recent' => FALSE,
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
