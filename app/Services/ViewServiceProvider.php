<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\View\Composers\StoreComposer;
use App\Http\View\Composers\CustomerFormComposer;

class ViewServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Composer global pour toutes les vues
        View::composer('*', StoreComposer::class);
        
        // Composer spécifique pour les formulaires clients
        View::composer(
            ['customers.create', 'customers.edit'], 
            CustomerFormComposer::class
        );
    }
}