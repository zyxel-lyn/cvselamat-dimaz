<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        View::share('storeSettings', \App\Models\Setting::current());
        View::share('navCategories', \App\Models\Category::orderBy('name')->get());
        View::share('cartCount', auth()->check()
            ? (int) \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
            : 0);
    }
}
