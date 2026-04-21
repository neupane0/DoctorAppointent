<?php

return [
    'merchant_id' => env('ESEWA_MERCHANT_ID', 'EPAYTEST'),
    'secret_key' => env('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'),
    'product_code' => env('ESEWA_PRODUCT_CODE', 'EPAYTEST'),
    'payment_url' => env('ESEWA_PAYMENT_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form'),
    'production' => env('ESEWA_PRODUCTION', false),
    'sandbox' => env('APP_ENV') === 'local',
];
