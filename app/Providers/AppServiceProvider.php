<?php

namespace App\Providers;

use App\Models\Asset;
use App\Policies\AssetPolicy;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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

        // Force HTTPS in production or when behind a proxy (like localtunnel/ngrok)
        if (config('app.env') === 'production' || request()->header('x-forwarded-proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Register policy mapping for Assets
        Gate::policy(Asset::class, AssetPolicy::class);

        // Tell Cashier to use the Company model
        \Laravel\Cashier\Cashier::useCustomerModel(\App\Models\Company::class);
    }
}
