<?php

declare(strict_types=1);

namespace DMX\ShortMessageService\Helpers;

use RuntimeException;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Illuminate\Container\Container;
use DMX\ShortMessageService\Contracts\IGateway;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

class GatewayManager
{
    public const RESPONSE_STATUS_UNKNOWN = 'UNK';
    public const RESPONSE_STATUS_SENT = 'SENT';
    public const RESPONSE_STATUS_FAILED = 'FAILED';
    public const RESPONSE_STATUS_ERROR = 'ERROR';

    /**
     * @var string
     */
    private static string $defaultGatewayName = 'SimpleSMS';

    /**
     * Instance of the application defined configuration repository.
     *
     * @var ConfigRepository|null
     */
    private static ?ConfigRepository $config = null;

    /**
     * Get the concrete configuration repository instance.
     *
     * @return ConfigRepository
     *
     * @throws BindingResolutionException
     */
    protected static function config(): ConfigRepository
    {
        if (self::$config === null) {
            self::$config = Container::getInstance()->make('config');
        }

        return self::$config;
    }

    /**
     * Get the default configuration array for a gateway.
     *
     * @return array
     */
    public static function getDefaultConfig(): array
    {
        return [
            'className' => null,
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
     * Get the configuration for a gateway.
     *
     * @param string $gatewayName
     *
     * @return array
     */
    public static function getGatewayConfig(string $gatewayName): array
    {
        try {
            $config = Arr::wrap(self::config()->get('sms-service.gateways', []));
        } catch (BindingResolutionException $exception) {
            error_log(__METHOD__ . ' => ' . $exception->getMessage());

            $config = [];
        }

        if (empty($config)) {
            throw new RuntimeException('No configuration found for the designated sms gateways!');
        }

        return array_merge(
            Arr::get($config, $gatewayName, []),
            self::getDefaultConfig()
        );
    }

    /**
     * Get a list of configured gateways.
     *
     * @return array|string[]
     */
    public static function getSupportedGateways(): array
    {
        try {
            return array_keys(
                Arr::wrap(self::config()->get('sms-service.gateways', []))
            );
        } catch (BindingResolutionException $exception) {
            error_log(__METHOD__ . ' => ' . $exception->getMessage());

            return [];
        }
    }

    /**
     * @param string $gatewayName
     *
     * @return IGateway
     *
     * @throws BindingResolutionException
     */
    public static function createGateway(string $gatewayName = 'default'): IGateway
    {
        if (empty($gatewayName)) {
            throw new InvalidArgumentException('Missing gateway name!');
        }

        $gatewayName = trim($gatewayName);
        if (Str::lower($gatewayName) === 'default') {
            $gatewayName = trim(self::config()->get('sms-service.default', self::$defaultGatewayName));
        }

        if (!in_array(trim($gatewayName), self::getSupportedGateways())) {
            throw new RuntimeException('The designated sms gateway could not be found!');
        }

        $config = self::getGatewayConfig($gatewayName);
        if (empty($config['className'])) {
            throw new RuntimeException('No class name found for the designated sms gateway!');
        }

        return Container::getInstance()->make($config['className']);
    }
}
