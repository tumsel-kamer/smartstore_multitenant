<?php

namespace App\Http\View\Composers;

use App\Models\Setting;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class StoreComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
<<<<<<< HEAD
        // ✅ IMPORTANT : Ne charger que pour les requêtes web ET les utilisateurs authentifiés
        if (app()->runningInConsole() || !Auth::check()) {
            // Fournir des valeurs par défaut pour les pages publiques (login, etc.)
            $view->with([
                'storeName' => config('app.name', 'SmartStore'),
                'storeLogo' => null,
                'currencySymbol' => 'FCFA',
                'activeStore' => null,
            ]);
=======
        // Ne charger que pour les requêtes web, pas pour les commandes console
        if (app()->runningInConsole()) {
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
            return;
        }

        // 1. Charger les settings globaux depuis la base de données
        try {
            if (Schema::hasTable('settings')) {
                $settings = Cache::rememberForever('app_settings', function () {
                    return Setting::all()->pluck('value', 'key')->all();
                });

                $view->with([
                    'storeName' => $settings['store_name'] ?? config('app.name', 'SmartStore'),
                    'storeLogo' => $settings['store_logo'] ?? null,
                    'currencySymbol' => $settings['currency_symbol'] ?? 'FCFA',
                ]);
<<<<<<< HEAD
            } else {
                $view->with([
                    'storeName' => config('app.name', 'SmartStore'),
                    'storeLogo' => null,
                    'currencySymbol' => 'FCFA',
                ]);
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
            }
        } catch (\Exception $e) {
            Log::error("Erreur chargement settings: " . $e->getMessage());
            $view->with([
                'storeName' => config('app.name', 'SmartStore'),
                'storeLogo' => null,
                'currencySymbol' => 'FCFA',
            ]);
        }

        // 2. Charger le magasin actif de l'utilisateur connecté
        $user = Auth::user();
        if ($user && $user->store_id) {
<<<<<<< HEAD
            try {
                $activeStore = Store::find($user->store_id);
                $view->with('activeStore', $activeStore);
            } catch (\Exception $e) {
                Log::error("Erreur chargement store: " . $e->getMessage());
                $view->with('activeStore', null);
            }
=======
            $activeStore = Store::find($user->store_id);
            $view->with('activeStore', $activeStore);
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
        } else {
            $view->with('activeStore', null);
        }
    }
}