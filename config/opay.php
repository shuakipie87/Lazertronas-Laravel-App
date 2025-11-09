<?php
return [
    'website_id'     => env('OPAY_WEBSITE_ID'),
    'user_id' => env('OPAY_USER_ID'),
    'signature'      => env('OPAY_SIGNATURE'),
    'redirect_url' => env('APP_URL').'/order/success/',
    'web_service_url' => env('APP_URL').'/order/callback',
    'redirect_url_gift' => env('APP_URL').'/gift/success/',
    'web_service_url_gift' => env('APP_URL').'/gift/callback',
    'test' => env('OPAY_TEST', false)
];