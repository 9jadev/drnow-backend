<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp Business API Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration for WhatsApp Business API integration.
    | Make sure to set the corresponding environment variables in your .env file.
    |
    */

    'system_user_token' => env('WHATSAPP_SYSTEM_USER_API', 'EAA7je4KJpEsBPLsSZBXaK4lmmlygYYdZCDmiVwkwsTZBSoXHOcZBko5iLhsynkDD27hYXEZBR5HM8GQK4GvETVnU8HVX0Y3WcLZBtez2ExZCwzJWWXCKtrumJpuVrYOSFeMMIgRRSz0rbrGNRJd6FkQDHg9LqnjN4Hy5et8dcx7fFaKeudSDCXAoIzSYZANNkOppfywZCtYH8c9GhRjL62gX97ZBFdoyqkRDin7ot1Klwd'),

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    */

    'api_version' => env('WHATSAPP_API_VERSION', 'v20.0'),

    'base_url' => env('WHATSAPP_BASE_URL', 'https://graph.facebook.com'),

    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),

    'business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration
    |--------------------------------------------------------------------------
    */

    'webhook' => [
        'verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN'),
        'url' => env('WHATSAPP_WEBHOOK_URL'),
        'secret' => env('WHATSAPP_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Message Settings
    |--------------------------------------------------------------------------
    */

    'message' => [
        'timeout' => env('WHATSAPP_MESSAGE_TIMEOUT', 30),
        'max_retries' => env('WHATSAPP_MAX_RETRIES', 3),
        'retry_delay' => env('WHATSAPP_RETRY_DELAY', 5), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */

    'rate_limit' => [
        'messages_per_second' => env('WHATSAPP_RATE_LIMIT_PER_SECOND', 10),
        'messages_per_hour' => env('WHATSAPP_RATE_LIMIT_PER_HOUR', 1000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */

    'logging' => [
        'enabled' => env('WHATSAPP_LOGGING_ENABLED', true),
        'channel' => env('WHATSAPP_LOG_CHANNEL', 'single'),
        'level' => env('WHATSAPP_LOG_LEVEL', 'info'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Configuration
    |--------------------------------------------------------------------------
    */

    'media' => [
        'max_file_size' => env('WHATSAPP_MAX_FILE_SIZE', 16), // MB
        'allowed_types' => [
            'image' => ['jpeg', 'jpg', 'png', 'webp'],
            'audio' => ['aac', 'mp3', 'mpeg', 'amr', 'ogg'],
            'video' => ['mp4', '3gp'],
            'document' => ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'],
        ],
        'storage_disk' => env('WHATSAPP_MEDIA_DISK', 'public'),
        'storage_path' => env('WHATSAPP_MEDIA_PATH', 'whatsapp/media'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Template Configuration
    |--------------------------------------------------------------------------
    */

    'templates' => [
        'namespace' => env('WHATSAPP_TEMPLATE_NAMESPACE'),
        'language' => env('WHATSAPP_TEMPLATE_LANGUAGE', 'en_US'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    */

    'queue' => [
        'enabled' => env('WHATSAPP_QUEUE_ENABLED', true),
        'connection' => env('WHATSAPP_QUEUE_CONNECTION', 'redis'),
        'queue_name' => env('WHATSAPP_QUEUE_NAME', 'whatsapp'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Environment Settings
    |--------------------------------------------------------------------------
    */

    'environment' => env('APP_ENV', 'production'),

    'debug' => env('WHATSAPP_DEBUG', false),
];
