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
        // Ne charger que pour les requêtes web, pas pour les commandes console
        if (app()->runningInConsole()) {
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
            $activeStore = Store::find($user->store_id);
            $view->with('activeStore', $activeStore);
        } else {
            $view->with('activeStore', null);
        }
    }
}