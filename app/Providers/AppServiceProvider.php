<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('pagination.snapshot');

        RateLimiter::for('snapshot-upload', function (Request $request) {
            $key = trim((string) $request->header('X-Client-Id', '')) ?: $request->ip();

            return Limit::perMinute(30)->by($key)->response(function () {
                return response()->json([
                    'message' => 'Too many uploads. Please wait a moment.',
                ], 429);
            });
        });
    }
}
