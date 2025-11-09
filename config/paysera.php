<?php
return [
    'projectid'     => env('PAYSERA_PROJECT_ID'),
    'sign_password' => env('PAYSERA_SIGN_PASSWORD'),
    'test'          => env('PAYSERA_TEST', 0),

    'currency'      => 'EUR',
    'country'       => 'LT',

    /*
     * Order model namespace
     * Package can automatically set order model status
     * If null, nothing gone happen
     */
    'order_model_namespace' => \App\Order::class,

    /*
     * URI where Paysera will send callback
     */
    'callback_uri' => 'paysera/callback',

    /*
     * Accept and cancel routes names
     * PayseraMiddleWare will take care parsing data and etc.
     */
    'routes_names' => [
        'accept' => 'front.order.accept',
        'cancel' => 'front.order.cancel'
    ],

    /*
     * Used for get available payment methods
     * Here you can set what payment methods groupds should be return by default
     */
    'payment_groups' => ['e-banking', 'e-money', 'other'],


];