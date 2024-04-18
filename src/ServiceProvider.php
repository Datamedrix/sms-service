<?php

declare(strict_types=1);

namespace DMX\ShortMessageService;

use DMX\ShortMessageService\Gateways\SimpleSMS;
use Illuminate\Contracts\Foundation\Application;
use DMX\ShortMessageService\Contracts\IDispatcher;
use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Console\Commands\SendCommand;

class ServiceProvider extends \Illuminate\Support\ServiceProvider
{
    /**
     * Bootstrap any package services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
        // define the default package configuration
        //
        $this->mergeConfigFrom(
            __DIR__ . '/../config/sms-service.php',
            'sms-service'
        );

        //
        // define database migrations
        //
        $this->loadMigrationsFrom(realpath(__DIR__ . '/../database/migrations'));

        //
        // define publishes
        //
        $this->publishes([
            __DIR__ . '/../config/sms-service.php' => $this->app->configPath('sms-service.php'),
        ]);

        //
        // define commands
        //
        if ($this->app->runningInConsole()) {
            $this->commands([
                SendCommand::class,
            ]);
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(SimpleSMS::class, function (Application $app) {
            $config = GatewayManager::getGatewayConfig('SimpleSMS');

            return new SimpleSMS(
                ['api' => $config['api'] ?? []],
                $config['options'] ?? []
            );
        });

        $this->app->singleton(Dispatcher::class, function () {
            return new Dispatcher(GatewayManager::createGateway());
        });
        $this->app->alias(Dispatcher::class, IDispatcher::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides(): array
    {
        return [
            IDispatcher::class,
            Dispatcher::class,
            SimpleSMS::class,
        ];
    }
}
