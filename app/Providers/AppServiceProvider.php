<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // 🌟 THE CHEAT CODE: Forces the active language choice 
        // into EVERY SINGLE view file right before it prints to the screen.
        View::composer('*', function ($view) {
            if (session()->has('locale')) {
                app()->setLocale(session()->get('locale'));
            }
        });
    }
}