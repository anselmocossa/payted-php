<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payted API Token
    |--------------------------------------------------------------------------
    |
    | Your Payted API token for authentication. You can find this in your
    | Payted dashboard under API Settings.
    |
    */

    'api_token' => env('PAYTED_API_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Payted Webhook Secret
    |--------------------------------------------------------------------------
    |
    | Your webhook secret for validating incoming webhooks from Payted.
    | This is generated when you configure webhooks in your dashboard.
    |
    */

    'webhook_secret' => env('PAYTED_WEBHOOK_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the Payted API. You typically don't need to change
    | this unless you're using a custom environment.
    |
    */

    'base_url' => env('PAYTED_BASE_URL', 'https://pay.ted.co.mz/api'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The request timeout in seconds for API calls. Direct debit requests
    | may take longer as they wait for customer confirmation.
    |
    */

    'timeout' => env('PAYTED_TIMEOUT', 60),

    /*
    |--------------------------------------------------------------------------
    | Default App ID
    |--------------------------------------------------------------------------
    |
    | Your default app ID in Payted. This will be used if you don't specify
    | an app_id in your payment requests.
    |
    */

    'app_id' => env('PAYTED_APP_ID'),

];
