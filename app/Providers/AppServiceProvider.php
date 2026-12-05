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

        \Illuminate\Validation\Rules\Password::defaults(
            fn () => \Illuminate\Validation\Rules\Password::min(10)->letters()->numbers()
        );

        RateLimiter::for('snapshot-upload', function (Request $request) {
            // Key strictly by IP: the X-Client-Id header is client-controlled and
            // rotating it would otherwise bypass the limit entirely.
            return Limit::perMinute(30)->by('upload:'.$request->ip())->response(function () {
                return response()->json([
                    'message' => 'Too many uploads. Please wait a moment.',
                ], 429);
            });
        });
    }
}
