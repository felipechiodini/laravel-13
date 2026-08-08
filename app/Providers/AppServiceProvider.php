<?php

namespace App\Providers;

use App\Application\CreateUserDataLayer;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            CreateUserDataLayer::class,
            \App\Infrastructure\CreateUserDataLayer::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
