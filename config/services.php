<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'slims' => [
        'base_url' => env('SLIMS_API_BASE_URL'),
        'timeout' => env('SLIMS_API_TIMEOUT', 5),
        'book_cover_ttl' => (int) env('BOOK_COVER_CACHE_TTL', 86400),
        'publisher' => [
            'unsil' => env('SLIMS_UNSIL_PUBLISHER', 'UNSIL LIBRARY PUBLISHER'),
        ],
    ],

    'visitor' => [
        'track_interval' => (int) env('VISITOR_TRACK_INTERVAL', 900),
    ],

];
