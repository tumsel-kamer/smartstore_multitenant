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
        // ✅ AJOUT: Partager les informations du magasin avec TOUTES les vues
        View::share([
            'storeName' => env('ACTIVE_STORE_NAME', env('STORE_NAME', 'BestComputer')),
            'storeLogo' => env('ACTIVE_STORE_LOGO', env('STORE_LOGO', 'storage/logos/bestcomputer-logo.jpg')),
            'storeAddress' => env('ACTIVE_STORE_ADDRESS', env('STORE_ADDRESS', 'B15 MARCHE CENTRALE, YAOUNDE, CAMEROUN')),
            'storePhone' => env('STORE_PHONE', '+237 6 59 40 08 51'),
            'storeEmail' => env('STORE_EMAIL', 'contact@bestcomputer.cm'),
            'storeCurrency' => env('STORE_CURRENCY', 'XAF'),
            'currencySymbol' => env('STORE_CURRENCY_SYMBOL', 'FCFA'),
            'currentYear' => date('Y'),
        ]);

        // Les variables globales (storeName, storeLogo, currencySymbol) sont maintenant
        // partagées via View::share() ci-dessus pour une meilleure centralisation et performance.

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