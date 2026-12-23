<?php

namespace App\Providers;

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
        // Prevent Blade @verbatim regex from hitting default 1M pcre.backtrack_limit on large JSX views
        ini_set('pcre.backtrack_limit', '10000000');
    }
}
