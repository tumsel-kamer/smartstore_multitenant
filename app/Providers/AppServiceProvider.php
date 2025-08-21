<?php

namespace App\Providers;

// app/Providers/AppServiceProvider.php
use App\Http\View\Composers\AppComposer;
use App\Http\View\Composers\CustomerFormComposer;
use App\Http\View\Composers\HeaderComposer;
use App\Models\Product;
use App\Observers\ProductObserver;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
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

        // Partage global de variables dans toutes les vues
        View::composer('*', function ($view) {
            $view->with([
                'currencySymbol' => config('app_settings.currency_symbol', 'FCFA'),
                'appCurrency' => config('app_settings.currency_symbol', 'FCFA')
            ]);
        });
    }
}
