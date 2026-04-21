<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
        $this->app->register(\App\Providers\SplitServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if($this->app->environment('live')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrap();
        Passport::enablePasswordGrant();

        if (env('GOOGLE_CLOUD_KEY_FILE_BASE64')) {
            $decoded = base64_decode(env('GOOGLE_CLOUD_KEY_FILE_BASE64'));
            $path = base_path('service-account.json');
            file_put_contents($path, $decoded);
        }

        // if (env('APP_DEBUG') == true) {
        //     DB::listen(function ($query) {
        //         Log::info("SQL: " . $query->sql);
        //         Log::info("Bindings: " . implode(', ', $query->bindings));
        //         Log::info("Time: " . $query->time . "ms");
        //     });
        // }
    }
}
