<?php
// Exported from production with APIv4 on 14 Dec 2026.
// match: adopts the record that already exists. update 'unmodified': never overwrites an edit made on the site.
// cleanup 'never': removing this file never deletes the live record.

return [
  [
    'name' => 'ContactType_Volunteer',
    'entity' => 'ContactType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Volunteer',
        'label' => 'Volunteer',
        'parent_id.name' => 'Individual',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'ContactType_Institute',
    'entity' => 'ContactType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Institute',
        'label' => 'Institute',
        'parent_id.name' => 'Organization',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'ContactType_Goonj_Office',
    'entity' => 'ContactType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Goonj_Office',
        'label' => 'Goonj Office',
        'parent_id.name' => 'Organization',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'ContactType_Goonj_Processing_Center',
    'entity' => 'ContactType',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Goonj_Processing_Center',
        'label' => 'Goonj Processing Center',
        'parent_id.name' => 'Organization',
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
