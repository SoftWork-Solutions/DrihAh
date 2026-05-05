<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        Paginator::useBootstrapFive();

        RateLimiter::for('admin-actions', function (Request $request) {
            return Limit::perMinute(30)->by((string) optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('profile-update', function (Request $request) {
            return Limit::perMinute(10)->by((string) optional($request->user())->id ?: $request->ip());
        });
    }
}
