<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        Gate::define('admin', function ($user) {
            $admins = array_map('trim', explode(',', (string) config('cis.admins')));

            return in_array($user->codpes, $admins);
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
