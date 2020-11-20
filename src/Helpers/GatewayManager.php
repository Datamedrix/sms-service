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

namespace DMX\ShortMessageService\Helpers;

use Illuminate\Support\Str;
use Illuminate\Container\Container;
use DMX\ShortMessageService\Contracts\IGateway;
use DMX\ShortMessageService\Gateways\SimpleSMS;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

class GatewayManager
{
    public const RESPONSE_STATUS_UNKNOWN = 'UNK';
    public const RESPONSE_STATUS_SENT = 'SENT';
    public const RESPONSE_STATUS_FAILED = 'FAILED';
    public const RESPONSE_STATUS_ERROR = 'ERROR';

    /**
     * @var array|string[]
     */
    private static array $supportedGateways = [
        'SimpleSMS',
    ];

    /**
     * @var string
     */
    private static string $defaultGatewayName = 'SimpleSMS';

    /**
     * @var array|string[]
     */
    private static array $gatewayClassMap = [
        'SimpleSMS' => SimpleSMS::class,
    ];

    /**
     * @return array
     */
    public static function getDefaultConfig(): array
    {
        return [
            'api' => [
                'uri' => null,
                'api_id' => null,
                'api_secret' => null,
                'user' => null,
                'password' => null,
            ],
            'options' => [
                'valid' => 24, // time in hour the sms is valid
                'from' => null, // string, max. 11 characters, only alphanumeric values
                'request_delivery_status' => true,
            ],
        ];
    }

    /**
     * @return array|string[]
     */
    public static function getSupportedGateways(): array
    {
        return self::$supportedGateways;
    }

    /**
     * @param string $gatewayName
     *
     * @return IGateway
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public static function createGateway(string $gatewayName = 'default'): IGateway
    {
        if (empty($gatewayName)) {
            throw new \InvalidArgumentException('Missing gateway name!');
        }
        $gatewayName = trim($gatewayName);
        if (Str::lower($gatewayName) === 'default') {
            /** @var ConfigRepository $config */
            $config = Container::getInstance()->make('config');
            $gatewayName = trim($config->get('sms-gateway.default', self::$defaultGatewayName));
        }

        if (!in_array(trim($gatewayName), self::$supportedGateways)) {
            throw new \RuntimeException('Configured sms gateway could not be found!');
        }

        return Container::getInstance()->make(self::$gatewayClassMap[$gatewayName]);
    }
}
