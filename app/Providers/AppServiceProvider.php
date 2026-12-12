<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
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
        RateLimiter::for('auth-login', function (Request $request): array {
            $phoneNumber = $request->input('phone_number');

            return [
                Limit::perMinute(20)->by($request->ip()),
                Limit::perMinute(5)->by(hash('sha256', is_string($phoneNumber) ? $phoneNumber : '').'|'.$request->ip()),
            ];
        });
        RateLimiter::for('auth-signup', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('auth-refresh', fn (Request $request) => Limit::perMinute(10)->by((string) $request->user()?->getAuthIdentifier()));

        //
    }
}
