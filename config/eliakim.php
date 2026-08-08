<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Conservation des CV / données candidats (mois)
    |--------------------------------------------------------------------------
    */
    'cv_retention_months' => (int) env('CV_RETENTION_MONTHS', 24),

    /*
    |--------------------------------------------------------------------------
    | Matching local (sans API externe)
    |--------------------------------------------------------------------------
    */
    'matching' => [
        'enabled' => (bool) env('MATCHING_ENABLED', true),
        'engine' => 'local',
    ],
];
