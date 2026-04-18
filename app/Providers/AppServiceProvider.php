<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use App\Services\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('dashboard', function ($view) {

            if (auth()->check() && !session()->has('welcome_displayed')) {
                session()->flash('login_success', 'Welcome back, ' . auth()->user()->name . '! 🚀');
                session()->put('welcome_displayed', true);
            }
            
        });
    }
}
