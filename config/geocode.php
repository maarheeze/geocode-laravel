<?php

declare(strict_types=1);

return [
    'driver' => env('GEOCODE_DRIVER', 'google'),

    'drivers' => [
        'google' => [
            'apiKey' => env('GEOCODE_GOOGLE_MAPS_API_KEY'),
        ],

        'pdok' => [],
    ],

    'cache' => [
        'enabled' => env('GEOCODE_CACHE_ENABLED', true),
        'table' => env('GEOCODE_CACHE_TABLE', 'geocode_cache'),
    ],
];
