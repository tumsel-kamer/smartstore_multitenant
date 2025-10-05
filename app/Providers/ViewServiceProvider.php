<?php

namespace App\Providers;

use App\Http\View\Composers\AppComposer;
use App\Http\View\Composers\CustomerFormComposer;
use App\Http\View\Composers\HeaderComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\View\Composers\StoreViewComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Les variables globales (storeName, storeLogo, currencySymbol) sont maintenant
        // partagées via AppServiceProvider pour une meilleure centralisation et performance.

        // Appliquer des View Composers spécifiques à certaines vues
        View::composer([
            'auth.login',
            'auth.register',
            'layouts.app',
            'layouts.guest',
        ], StoreViewComposer::class);

        View::composer(
            ['layouts.partials.header', 'layouts.partials.footer', 'layouts.app'],
            AppComposer::class
        );

        View::composer('layouts.partials.header', HeaderComposer::class);
        View::composer(['customers.create', 'customers.edit'], CustomerFormComposer::class);
    }
}