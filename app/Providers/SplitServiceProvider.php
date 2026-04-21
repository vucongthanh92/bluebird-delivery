<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use SplitIO\Sdk;

class SplitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('split.client', function ($app) {
            $cfg = config('split');

            $sdkConfig = [
                'cache' => [
                    'adapter'    => data_get($cfg, 'cache.adapter', 'predis'),
                    'parameters' => data_get($cfg, 'cache.parameters', []),
                    'options'    => data_get($cfg, 'cache.options', []),
                ],
                'log' => data_get($cfg, 'log'),
            ];

            $factory = Sdk::factory($cfg['sdk_key'] ?? '', $sdkConfig);

            return $factory->client();
        });
    }

    public function boot(): void
    {

    }
}
