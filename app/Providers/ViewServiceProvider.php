<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\View\Composers\CustomerFormComposer;
use App\Http\View\Composers\StoreComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
       public function boot()
    {
        // Composer global pour toutes les vues
        // View::composer('*', StoreComposer::class);
        
        // Composer spécifique pour les formulaires clients
        View::composer(
            ['customers.create', 'customers.edit'], 
            CustomerFormComposer::class
        );
    }
}