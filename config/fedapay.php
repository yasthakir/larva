<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FedaPay Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your FedaPay integration settings
    |
    */

    'api_key' => env('FEDAPAY_API_KEY', ''),
    'secret_key' => env('FEDAPAY_SECRET_KEY', ''),
    'sandbox' => env('FEDAPAY_SANDBOX', true),
    'currency' => env('FEDAPAY_CURRENCY', 'XOF'),
    'api_version' => env('FEDAPAY_API_VERSION', 'v1'),
    'api_url' => [
        'sandbox' => 'https://sandbox-api.fedapay.com',
        'live' => 'https://api.fedapay.com',
    ],
];