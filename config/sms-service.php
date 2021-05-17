<?php
/**
 * ----------------------------------------------------------------------------
 * This code is part of an application or library developed by Datamedrix and
 * is subject to the provisions of your License Agreement with
 * Datamedrix GmbH.
 *
 * @copyright (c) 2020 Datamedrix GmbH
 * ----------------------------------------------------------------------------
 * @author        Christian Graf <c.graf@datamedrix.com>
 */

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default SMS Gateway
    |--------------------------------------------------------------------------
    |
    | This option defines the default SMS gateway that gets used when sending
    | a SMS messages to the an recipient. The name specified in this option should match
    | one of the gateways defined in the "gateways" configuration array.
    |
    */

    'default' => 'SimpleSMS',

    /*
    |--------------------------------------------------------------------------
    | SMS Gateway
    |--------------------------------------------------------------------------
    |
    | Here you may configure the SMS gateways for your application.
    |
    */

    'gateways' => [
        'SimpleSMS' => [
            'api' => [
                'uri' => env('SMS_GATEWAY_API_URI', 'https://api.websms.com/simplesms/http'),
                'api_id' => env('SMS_GATEWAY_API_ID', null),
                'api_secret' => env('SMS_GATEWAY_API_SECRET', null),
                'user' => env('SMS_GATEWAY_API_USER', null),
                'password' => env('SMS_GATEWAY_API_PASSWORD', null),
            ],
            'options' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common options
    |--------------------------------------------------------------------------
    |
    | Configuration of optional settings used by all gateways which need to.
    |
    */

    'options' => [
        'validity' => (int) env('SMS_VALIDITY', 24), // time in hour the sms is valid
        'from' => env('SMS_FROM', null), // string, max. 11 characters, only alphanumeric values
        'request_delivery_status' => (bool) env('SMS_REQUEST_DELIVERY_STATUS', true),
    ],
];
