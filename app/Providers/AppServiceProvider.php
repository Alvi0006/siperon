<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
        app()->setLocale('id');

        if (env('APP_ENV') !== 'local' && ! app()->runningInConsole()) {
            $host = request()->getHost();

            if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
                return;
            }

            URL::forceScheme('https');
        }
    }
}
