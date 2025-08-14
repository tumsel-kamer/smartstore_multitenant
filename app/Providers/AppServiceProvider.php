<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\View;
use App\Observers\ProductObserver;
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
        Product::observe(ProductObserver::class);
         // Share the store name with all views
        View::share('storeName', config('store.name'));
        // Share the store logo with all views
        View::share('storeLogo', config('store.logo'));
    }
}
