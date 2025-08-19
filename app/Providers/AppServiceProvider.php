<?php

namespace App\Providers;

// app/Providers/AppServiceProvider.php
use App\Http\View\Composers\AppComposer;
use App\Http\View\Composers\CustomerFormComposer;
use App\Http\View\Composers\HeaderComposer;
use App\Models\Product;
use App\Observers\ProductObserver;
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
        Product::observe(ProductObserver::class);

        // Use a View Composer to share data with specific views.
        // This is more targeted and maintainable than View::share().
        View::composer(
            ['layouts.partials.header', 'layouts.partials.footer', 'layouts.app'],
            AppComposer::class
        );

        // Register the HeaderComposer to share store name and logo with the header view.
        View::composer(
            'layouts.header', 
            HeaderComposer::class);
       
        View::composer(
            ['customerq.create', 'customers.edit'],
            CustomerFormComposer::class
        );
    }
}

