<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Set public path for shared hosting early (before services boot)
        if (defined('LARAVEL_PUBLIC_PATH')) {
            $this->app->usePublicPath(LARAVEL_PUBLIC_PATH);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

