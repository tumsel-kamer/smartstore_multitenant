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
<<<<<<< HEAD
        // View::composer('*', StoreComposer::class);
=======
        View::composer('*', StoreComposer::class);
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
        
        // Composer spécifique pour les formulaires clients
        View::composer(
            ['customers.create', 'customers.edit'], 
            CustomerFormComposer::class
        );
    }
}