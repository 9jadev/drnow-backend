<?php

use Illuminate\Support\Str;

return [
    'safe_haven_base_url' => env('SAFE_HAVEN_BASE_URL', 'https://api.sandbox.safehavenmfb.com/'),
    'safe_haven_client_id' => env("SAFE_HAVEN_CLIENT_ID", 'f23d95e4d3baa774b3940ddbd335bf3b'),
    'safe_haven_client_assertion' => env("SAFE_HAVEN_CLIENT_ASSERTION"),
    'safe_haven_access_token' => env("SAFE_HAVEN_ACCESS_TOKEN"),
    'safe_haven_account_number' => env('SAFE_HAVEN_ACCOUNT_NUMBER', '0118356022')
];
