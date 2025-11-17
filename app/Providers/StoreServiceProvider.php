<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;

class StoreServiceProvider extends ServiceProvider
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
        // Partager les informations du magasin avec toutes les vues
        View::composer('*', function ($view) {
<<<<<<< HEAD
            // Vérifier si on est dans la console
            if (app()->runningInConsole()) {
                return;
            }

            // Valeurs par défaut
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
            $view->with([
                'storeName' => Config::get('store.name', Config::get('app.name', 'SmartStore')),
                'storeLogo' => Config::get('store.logo'),
                'storeAddress' => Config::get('store.address'),
                'storePhone' => Config::get('store.phone'),
                'storeEmail' => Config::get('store.email'),
                'storeCurrency' => Config::get('store.currency', 'XAF'),
                'storeCurrencySymbol' => Config::get('store.currency_symbol', 'FCFA'),
<<<<<<< HEAD
                'activeStore' => null, // Désactivé temporairement
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
            ]);
        });
    }
}