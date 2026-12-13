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
        RateLimiter::for('form-submit', function (Request $request) {
            if ($request->user()) {
                return Limit::perMinute(5)->by('user:' . $request->user()->id);
            }

            $limits = [
                Limit::perMinute(5)->by('session:' . $request->session()->getId()),
            ];

            if ($request->filled('email')) {
                $limits[] = Limit::perMinute(5)->by('email:' . strtolower(trim((string) $request->input('email'))));
            }

            return $limits;
        });

        RateLimiter::for('register-submit', function (Request $request) {
            $limits = [
                Limit::perMinute(5)->by('register:session:' . $request->session()->getId()),
            ];

            if ($request->filled('email')) {
                $limits[] = Limit::perMinute(5)->by('register:email:' . strtolower(trim((string) $request->input('email'))));
            }

            return $limits;
        });

        RateLimiter::for('login-submit', function (Request $request) {
            $key = $request->filled('email')
                ? 'login:email:' . strtolower(trim((string) $request->input('email'))) . '|' . $request->ip()
                : 'login:session:' . $request->session()->getId() . '|' . $request->ip();

            return Limit::perMinute(10)->by($key);
        });
    }
}
