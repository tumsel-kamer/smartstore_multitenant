<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;

class SetActiveStore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur est authentifié
        if (Auth::check()) {
            $user = Auth::user();
            
            // Récupérer la boutique active de l'utilisateur
            if ($user->store_id) {
                $activeStore = Store::find($user->store_id);
            } else {
                // Si l'utilisateur n'a pas de boutique, prendre la première active
                $activeStore = Store::active()->first();
                
                // Assigner automatiquement cette boutique à l'utilisateur
                if ($activeStore) {
                    $user->update(['store_id' => $activeStore->id]);
                }
            }
            
            // Partager les informations de la boutique avec toutes les vues
            if ($activeStore) {
                View::share([
                    'activeStore' => $activeStore,
                    'storeName' => $activeStore->name,
                    'storeLogo' => $activeStore->logo ? asset('storage/' . $activeStore->logo) : asset('images/default-logo.png'),
                    'storeAddress' => $activeStore->address,
                    'storePhone' => $activeStore->phone,
                    'storeEmail' => $activeStore->email,
                    'storeCurrency' => $activeStore->currency,
                    'storeCurrencySymbol' => $activeStore->currency_symbol,
                    'storeTaxRate' => $activeStore->tax_rate,
                ]);
            } else {
                // Valeurs par défaut depuis .env si aucune boutique n'existe
                View::share([
                    'activeStore' => null,
                    'storeName' => config('app.store_name', env('STORE_NAME', 'SmartStore')),
                    'storeLogo' => asset(env('STORE_LOGO', 'images/default-logo.png')),
                    'storeAddress' => env('STORE_ADDRESS', ''),
                    'storePhone' => env('STORE_PHONE', ''),
                    'storeEmail' => env('STORE_EMAIL', ''),
                    'storeCurrency' => env('STORE_CURRENCY', 'XAF'),
                    'storeCurrencySymbol' => env('STORE_CURRENCY_SYMBOL', 'FCFA'),
                    'storeTaxRate' => env('STORE_TAX_RATE', 19.25),
                ]);
            }
        } else {
            // Pour les utilisateurs non authentifiés (page login, etc.)
            View::share([
                'activeStore' => null,
                'storeName' => config('app.store_name', env('STORE_NAME', 'SmartStore')),
                'storeLogo' => asset(env('STORE_LOGO', 'images/default-logo.png')),
                'storeAddress' => env('STORE_ADDRESS', ''),
                'storePhone' => env('STORE_PHONE', ''),
                'storeEmail' => env('STORE_EMAIL', ''),
                'storeCurrency' => env('STORE_CURRENCY', 'XAF'),
                'storeCurrencySymbol' => env('STORE_CURRENCY_SYMBOL', 'FCFA'),
                'storeTaxRate' => env('STORE_TAX_RATE', 19.25),
            ]);
        }

        return $next($request);
    }
}