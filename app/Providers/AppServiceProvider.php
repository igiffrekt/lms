<?php

namespace App\Providers;

use App\Services\ContentAccessService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // ContentAccessService - centralized content access logic (FIZ-06)
        $this->app->singleton(ContentAccessService::class, function ($app) {
            return new ContentAccessService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
    }
}
