<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use App\Http\View\Composers\AppComposer;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use App\Observers\ProductObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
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
        // Partager les paramètres globaux depuis la base de données avec mise en cache.
        try {
            if (Schema::hasTable('settings')) {
                $settings = Cache::rememberForever('app_settings', function () {
                    Log::info('Mise en cache des paramètres de l\'application.');
                    return Setting::all()->pluck('value', 'key')->all();
                });

                // Partager les paramètres avec toutes les vues.
                // View::share est plus performant que View::composer('*') pour des variables simples.
                View::share('storeName', $settings['store_name'] ?? config('app.name', 'SmartStore Manager'));
                View::share('storeLogo', $settings['store_logo'] ?? null);
                View::share('currencySymbol', $settings['currency_symbol'] ?? 'FCFA');
            }
        } catch (\Exception $e) {
            // En cas d'erreur (ex: pendant les migrations), ne pas bloquer l'application
            Log::error("Impossible de charger les paramètres de l'application: " . $e->getMessage());
            // Fournir des valeurs par défaut sûres
            View::share('storeName', config('app.name', 'BestComputer'));
            View::share('storeLogo', null);
            View::share('currencySymbol', 'FCFA');
        }

        // Manually register the guest layout component
        Blade::component('guest-layout', 'layouts.guest');

        // Enregistrer le middleware API
        $this->app['router']->aliasMiddleware('api.response', \App\Http\Middleware\ApiResponseMiddleware::class);
        
        // Pour la compatibilité avec les anciennes versions de MySQL.
        Schema::defaultStringLength(191);       

        Product::observe(ProductObserver::class);

        // ============================================================
        // DIRECTIVES BLADE POUR LE FORMATAGE DES MONTANTS
        // ============================================================
        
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

        // ============================================================
        // DIRECTIVES BLADE POUR LES PERMISSIONS DU MENU
        // ============================================================
        
        // Directive @showSection - Afficher les sections du menu selon permissions
        Blade::if('showSection', function ($section) {
            if (!auth()->check()) {
                return false;
            }

            $user = auth()->user();

            switch ($section) {
                case 'ventes-commandes':
                    return $user->can('voir-ventes') 
                        || $user->can('creer-ventes')
                        || $user->can('voir-commandes')
                        || $user->can('creer-commandes')
                        || $user->can('gerer-devis')
                        || $user->can('gerer-retours');

                case 'produits-clients':
                    return $user->can('voir-produits')
                        || $user->can('creer-produits')
                        || $user->can('gerer-categories')
                        || $user->can('gerer-produits-archives')
                        || $user->can('voir-clients')
                        || $user->can('creer-clients')
                        || $user->can('gerer-groupes-clients')
                        || $user->can('gerer-inventaire');

                case 'finances':
                    return $user->can('voir-dashboard-financier')
                        || $user->can('gerer-creances')
                        || $user->can('gerer-banque')
                        || $user->can('gerer-depenses');

                default:
                    return false;
            }
        });

        // Directive @isAdmin - Vérifier si l'utilisateur a des droits admin
        Blade::if('isAdmin', function () {
            if (!auth()->check()) {
                return false;
            }

            $user = auth()->user();
            
            return $user->can('gerer-utilisateurs-systeme')
                || $user->can('gerer-roles-permissions')
                || $user->can('gerer-parametres-generaux')
                || $user->can('gerer-sauvegardes')
                || $user->can('vider-cache-systeme');
        });

        // Variable partagée simple pour l'année en cours
        View::share('currentYear', now()->year);
    }
}