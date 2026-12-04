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
        // Batas dihitung per token alat, bukan per IP (beberapa alat bisa satu jaringan).
        RateLimiter::for('device', fn (Request $request) => [
            Limit::perMinute(60)->by('token:'.hash('sha256', (string) $request->bearerToken())),
            Limit::perMinute(600)->by('ip:'.$request->ip()),
        ]);
    }
}
