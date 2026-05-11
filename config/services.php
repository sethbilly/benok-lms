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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'auth' => [
        'otp_minutes' => (int) env('OTP_EXPIRES_MINUTES', 10),
    ],

    'mnotify' => [
        'api_key' => env('MNOTIFY_API_KEY', 'nQsSyjtwvkVUWRxoVabP4yuN2'),
        'sender_id' => env('MNOTIFY_SENDER_ID', 'benok-lms'),
        'api_url' => env('MNOTIFY_API_URL', 'https://api.mnotify.com/api/sms/quick?key='),
    ],

];
