<?php
/**
 * ----------------------------------------------------------------------------
 * This code is part of an application or library developed by Datamedrix and
 * is subject to the provisions of your License Agreement with
 * Datamedrix GmbH.
 *
 * @copyright (c) 2020 Datamedrix GmbH
 * ----------------------------------------------------------------------------
 * @author Christian Graf <c.graf@datamedrix.com>
 */

declare(strict_types=1);

namespace DMX\ShortMessageService;

use Illuminate\Support\Arr;
use DMX\ShortMessageService\Gateways\SimpleSMS;
use Illuminate\Contracts\Foundation\Application;
use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Console\Commands\SendCommand;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

class ServiceProvider extends \Illuminate\Support\ServiceProvider
{
    /**
     * Bootstrap any package services.
     *
     * @return void
     */
    public function boot()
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
    public function register()
    {
        $this->app->singleton(SimpleSMS::class, function (Application $app) {
            /** @var ConfigRepository $config */
            $config = $app->make('config');

            return new SimpleSMS(
                Arr::wrap($config->get('sms-service.gateways.SimpleSMS', [])),
                Arr::wrap($config->get('sms-service.options', []))
            );
        });

        $this->app->singleton(Dispatcher::class, function () {
            return new Dispatcher(GatewayManager::createGateway());
        });
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [
            SimpleSMS::class,
            Dispatcher::class,
        ];
    }
}
