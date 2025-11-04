<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password as PasswordRule;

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
        $this->configureApiRateLimiting();
        $this->configurePasswordDefaults();
    }

    private function configureApiRateLimiting(): void
    {
        $rateLimit = config('api.rate_limit');

        RateLimiter::for('api', function (Request $request) use ($rateLimit) {
            $maxAttempts = (int) ($rateLimit['attempts'] ?? 60);
            $decayMinutes = (int) ($rateLimit['decay_minutes'] ?? 1);

            return Limit::perMinutes($decayMinutes, $maxAttempts)
                ->by($request->user()?->getAuthIdentifier() ?? $request->ip());
        });
    }

    private function configurePasswordDefaults(): void
    {
        PasswordRule::defaults(function () {
            return PasswordRule::min(12)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });
    }
}
