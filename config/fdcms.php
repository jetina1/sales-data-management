<?php

return [

  /*
  |--------------------------------------------------------------------------
  | Subagent short code (external system)
  |--------------------------------------------------------------------------
  */

  'subagent_short_code' => env('SUBAGENT_SHORT_CODE', '892989'),

  /*
  |--------------------------------------------------------------------------
  | CBE agent short code quota (assigned per agent on submission)
  |--------------------------------------------------------------------------
  */

  'short_code' => [
      'min' => (int) env('SHORT_CODE_RANGE_MIN', 405900),
      'max' => (int) env('SHORT_CODE_RANGE_MAX', 405924),
      'low_quota_threshold' => (int) env('SHORT_CODE_LOW_QUOTA_THRESHOLD', 10),
  ],

  /*
  |--------------------------------------------------------------------------
  | Ethiopian regions (Arcane / CBE registration)
  |--------------------------------------------------------------------------
  */

  'regions' => [
      'Tigray',
      'Afar',
      'Amara',
      'Oromia',
      'Somali',
      'Benishangul-Gumuz',
      'SNNP',
      'Gambela',
      'Harari',
      'Addis Ababa',
      'Diredawa',
      'Sidama',
  ],

  /*
  |--------------------------------------------------------------------------
  | Agent registration districts (CBE branch / office locations)
  |--------------------------------------------------------------------------
  */

  'agent_districts' => [
      'Adama',
      'Bahir Dar',
      'Dessie',
      'Dire Dawa',
      'East Addis Ababa',
      'Gonder',
      'Hawassa',
      'Jimma',
      'Mekele',
      'Nekemte',
      'North Addis Ababa',
      'Shashemene',
      'South Addis Ababa',
      'West Addis Ababa',
      'Wolayita Sodo',
      'Head Office',
      'Ambo',
      'Arada',
      'Assela',
      'Bale Robe',
      'Bole',
      'Debre Brehan',
      'Debre Markos',
      'Dilla',
      'Hossaina',
      'Jijiga',
      'Kirkos',
      'Kolfe',
      'Megenagna',
      'Merkato',
      'Mettu',
      'Nifas Silk',
      'Woldiya',
      'Yeka',
      'Shire',
      'Semera',
      'Gullele',
      'Kality',
  ],

];
