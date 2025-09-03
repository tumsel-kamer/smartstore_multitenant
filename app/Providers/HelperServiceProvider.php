<?php

// Add this to your AppServiceProvider boot method or create a new service provider:
// app/Providers/HelperServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\CurrencyHelper;

class HelperServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Make currency helper available in Blade views
        view()->composer('*', function ($view) {
            $view->with('currency', new CurrencyHelper());
        });
    }
}