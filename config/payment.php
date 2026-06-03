<?php

return [
    /*
    |--------------------------------------------------------------------------
    | TPBank / VietQR
    |--------------------------------------------------------------------------
    */

    'tpbank_code' => env('TPBANK_CODE', 'TPB'),
    'tpbank_account_no' => env('TPBANK_ACCOUNT_NO', '0123456789'),
    'tpbank_account_name' => env('TPBANK_ACCOUNT_NAME', 'NGUYEN MINH TRI'),

    /*
    |--------------------------------------------------------------------------
    | SePay Webhook
    |--------------------------------------------------------------------------
    */

    'sepay_webhook_api_key' => env('SEPAY_WEBHOOK_API_KEY', ''),
];