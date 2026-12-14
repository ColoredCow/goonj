<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'EckEntityType_Collection_Source_Vehicle_Dispatch',
    'entity' => 'EckEntityType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Collection_Source_Vehicle_Dispatch',
        'label' => 'Collection Source Vehicle Dispatch',
        'in_recent' => FALSE,
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
