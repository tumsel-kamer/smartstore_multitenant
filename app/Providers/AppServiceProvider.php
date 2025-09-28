<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache; 
use Illuminate\Support\Facades\Log;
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
        // Partager les paramètres globaux depuis la base de données avec mise en cache (Commenté temporairement)
        try {
            if (Schema::hasTable('settings')) {
                // Mettre en cache pour toujours (ou jusqu'à ce qu'il soit vidé manuellement)
                $settings = Cache::rememberForever('app_settings', function () {
                    // Charger tous les paramètres et les transformer en un tableau associatif
                    return Setting::all()->pluck('value', 'key')->all();
                });
        
                // Partager chaque paramètre avec les vues
                View::share('storeName', $settings['store_name'] ?? config('app.name', 'SmartStore'));
                View::share('storeLogo', $settings['store_logo'] ?? null);
                View::share('currentYear', \Carbon\Carbon::now()->year);
            }
        } catch (\Exception $e) {
            // En cas d'erreur (ex: pendant les migrations), ne pas bloquer l'application
            Log::error("Impossible de charger les paramètres de l'application: " . $e->getMessage());
            View::share('storeName', config('app.name', 'SmartStore'));
            View::share('storeLogo', null);
            View::share('currentYear', \Carbon\Carbon::now()->year);
        }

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
