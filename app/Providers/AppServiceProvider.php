<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Apply user's saved locale on every request
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (session()->has('locale')) {
                app()->setLocale(session('locale'));
            } elseif (auth()->check() && !empty(auth()->user()->preferences['language'])) {
                app()->setLocale(auth()->user()->preferences['language']);
            }
        });
    }
}
