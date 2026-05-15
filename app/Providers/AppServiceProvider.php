<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Gate;
use App\Models\Asset;
use App\Policies\AssetPolicy;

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
        // Set the correct lang path for Laravel 11
        $this->app->useLangPath(base_path('lang'));
        
        // Exclude locale cookie from encryption so it can be read easily
        EncryptCookies::except(['locale']);

        // Force HTTPS in production
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Register policy mapping for Assets
        Gate::policy(Asset::class, AssetPolicy::class);
    }
}
