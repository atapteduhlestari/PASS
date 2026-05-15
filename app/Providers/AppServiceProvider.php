<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Models\Product; 
use Illuminate\Support\Carbon;
use App\Observers\ProductObserver;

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
        //
         Product::observe(ProductObserver::class);
        Blade::component('layouts.partials.user-dropdown', 'user-dropdown');

         Carbon::setLocale('id');
    date_default_timezone_set('Asia/Jakarta');
    }
}
