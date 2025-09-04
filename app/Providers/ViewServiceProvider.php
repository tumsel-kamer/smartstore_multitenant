<?php

namespace App\Providers;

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
        // Appliquer le StoreViewComposer à toutes les vues d'authentification
        View::composer([
            'auth.login',
            'auth.register',
            'layouts.app',
            'layouts.guest'
        ], StoreViewComposer::class);

        // Ou pour toutes les vues (si vous voulez ces variables partout)
        // View::composer('*', StoreViewComposer::class);
    }
}