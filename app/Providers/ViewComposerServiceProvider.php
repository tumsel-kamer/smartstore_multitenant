<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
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
        // Partager les variables du store avec toutes les vues
        View::composer('*', function ($view) {
            $view->with([
                'storeName' => config('app.store.name'),
                'storeLogo' => config('app.store.logo'),
            ]);
        });
    }
}