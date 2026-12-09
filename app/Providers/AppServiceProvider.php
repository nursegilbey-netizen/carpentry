<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Owner-edited business facts (admin > Settings) override config/gilbey.php.
        try {
            if (Schema::hasTable('settings')) {
                foreach (Setting::overrides() as $key => $value) {
                    if ($value !== null && $value !== '') {
                        config(["gilbey.{$key}" => $value]);
                    }
                }
            }
        } catch (\Throwable) {
            // No database yet (fresh install, build step): fall back to config values.
        }

        RateLimiter::for('inquiries', fn (Request $request) => [
            Limit::perHour(5)->by('ip:'.$request->ip()),
            Limit::perDay(3)->by('email:'.strtolower((string) $request->input('email'))),
        ]);
    }
}
