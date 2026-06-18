<?php

declare(strict_types=1);

return [
    'api_key' => env('GEOCODE_GOOGLE_MAPS_API_KEY'),

    'cache' => [
        'enabled' => env('GEOCODE_CACHE_ENABLED', true),
        'table' => env('GEOCODE_CACHE_TABLE', 'geocode_cache'),
    ],
];
