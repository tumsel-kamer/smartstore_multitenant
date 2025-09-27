<?php

namespace App\Providers;

// app/Providers/AppServiceProvider.php
use App\Http\View\Composers\AppComposer;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use App\Observers\ProductObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * 
     * @return void
     */
    public function register(): void
    {
        // Register any application services.
    }

    /**
     * Bootstrap any application services.
     * 
     * @return void
     */
    public function boot(): void
    {
        // Manually register the guest layout component
        Blade::component('guest-layout', 'layouts.guest');

        // Enregistrer le middleware API
        $this->app['router']->aliasMiddleware('api.response', \App\Http\Middleware\ApiResponseMiddleware::class);
        
        // Pour éviter les erreurs de longueur de clé avec MySQL
        Schema::defaultStringLength(191);       

        Product::observe(ProductObserver::class);

        // Directive Blade pour formater les montants
        Blade::directive('currency', function ($expression) {
            return "<?php echo format_currency($expression); ?>";
        });
        
        // Directive pour le symbole seul
        Blade::directive('currencySymbol', function () {
            return "<?php echo currency_symbol(); ?>";
        });

        // Register custom Blade directive for currency formatting
        Blade::directive('fcfa', function ($expression) {
            return "<?php echo number_format((float)($expression), 0, '.', ' ') . ' FCFA'; ?>";
        });
        
        // Alternative directive for amounts without currency symbol
        Blade::directive('amount', function ($expression) {
            return "<?php echo number_format((float)($expression), 0, '.', ' '); ?>";
        });
    }
}
