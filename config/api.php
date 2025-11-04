<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Versions
    |--------------------------------------------------------------------------
    |
    | List all API versions that are currently supported by the application.
    |
    */
    'versions' => [
        'v1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default API Version
    |--------------------------------------------------------------------------
    |
    | The default API version will be used whenever a request does not
    | explicitly target a version through the URL or request headers.
    |
    */
    'default' => 'v1',
    
    /*
    |--------------------------------------------------------------------------
    | API Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure the default rate limiting thresholds for the public API.
    |
    */
    'rate_limit' => [
        'attempts' => (int) env('API_RATE_LIMIT_ATTEMPTS', 60),
        'decay_minutes' => (int) env('API_RATE_LIMIT_DECAY', 1),
    ],
];
