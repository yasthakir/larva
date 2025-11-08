<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register() {}

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            if (DB::connection()->getPdo()) {
                $views = __DIR__.'/../../resources/views/frontend/'.site_theme();
                $this->loadViewsFrom($views, 'frontend');
            }
        } catch (\Exception $e) {
            // Database connection failed
        }

    }
}
