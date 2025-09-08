<?php

namespace App\Providers;

// app/Providers/AppServiceProvider.php
use App\Http\View\Composers\AppComposer;
use App\Http\View\Composers\CustomerFormComposer;
use App\Http\View\Composers\HeaderComposer;
use App\Models\BlockedIp;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use App\Observers\ProductObserver;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register any application services.
        //$this->app->bind('block.suspicious.ips', BlockedIp::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enregistrer le middleware API
        $this->app['router']->aliasMiddleware('api.response', \App\Http\Middleware\ApiResponseMiddleware::class);
        
        // Pour éviter les erreurs de longueur de clé avec MySQL
        Schema::defaultStringLength(191);
        
        // Partager les données communes avec toutes les vues.
        // Les deux appels `view()->composer('*', ...)` ont été fusionnés ici.
        view()->composer('*', function ($view) {
            $view->with([
                'storeName' => config('app.store_name', 'SmartStore'),
                'storeLogo' => config('app.store_logo', null),
                'currencySymbol' => config('app_settings.currency_symbol', 'FCFA'),
            ]);
        });

        Product::observe(ProductObserver::class);

        // Use a View Composer to share data with specific views.
        // This is more targeted and maintainable than View::share().
        View::composer(
            ['layouts.partials.header', 'layouts.partials.footer', 'layouts.app'],
            AppComposer::class
        );

        // Register the HeaderComposer to share store name and logo with the header view.
        View::composer(
            'layouts.partials.header',
            HeaderComposer::class);
       
        View::composer(
            ['customers.create', 'customers.edit'],
            CustomerFormComposer::class
        );

        // Directive Blade pour formater les devises
        Blade::directive('currency', function ($amount) {
            return "<?php echo format_currency($amount); ?>";
        });

        // Directive pour afficher juste le symbole de devise
        Blade::directive('currencySymbol', function () {
            return "<?php echo config('app_settings.currency_symbol', 'FCFA'); ?>";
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
