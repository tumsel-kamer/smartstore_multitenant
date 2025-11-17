<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class StoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:gerer-boutiques')->except(['index', 'show', 'switch', 'apiIndex', 'currentStore']);
    }

    /**
     * Liste des magasins (Web)
     */
    public function index()
    {
        $user = auth()->user();
        
        if ($user->can('voir-tous-magasins')) {
            $stores = Store::withCount(['users', 'sales', 'products'])->get();
        } else {
            $stores = Store::where('id', $user->store_id)
                ->withCount(['users', 'sales', 'products'])
                ->get();
        }
        
<<<<<<< HEAD
        // ✅ Ajoutez le magasin actif
        $activeStore = $user->store_id ? Store::find($user->store_id) : null;
        
        return view('stores.index', compact('stores', 'activeStore'));
    }

    
       /**
     * Liste des magasins (API)
     */
    public function apiIndex()
    {
        $user = auth()->user();
        
        if ($user->can('voir-tous-magasins')) {
            $stores = Store::withCount(['users', 'sales', 'products'])->get();
        } else {
            $stores = Store::where('id', $user->store_id)
                ->withCount(['users', 'sales', 'products'])
                ->get();
        }
        
        return response()->json([
            'stores' => $stores,
            'current_store_id' => $user->store_id,
        ]);
    }

    /**
=======
        // ✅ Récupérer le nom du magasin actif depuis config/store.php
        $storeName = Config::get('store.name', 'SmartStore');
        
        return view('stores.index', compact('stores', 'storeName'));
    }

    /**
     * Liste des magasins (API)
     */
    public function apiIndex()
    {
        $user = auth()->user();
        
        if ($user->can('voir-tous-magasins')) {
            $stores = Store::withCount(['users', 'sales', 'products'])->get();
        } else {
            $stores = Store::where('id', $user->store_id)
                ->withCount(['users', 'sales', 'products'])
                ->get();
        }
        
        return response()->json([
            'stores' => $stores,
            'current_store_id' => $user->store_id,
        ]);
    }

    /**
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
     * Magasin actuel de l'utilisateur (API)
     */
    public function currentStore()
    {
        $user = auth()->user();
        $store = $user->store;
        
        if (!$store) {
            return response()->json([
                'error' => 'Aucun magasin attribué à cet utilisateur'
            ], 404);
        }
        
        return response()->json([
            'store' => $store->load(['users', 'settings']),
            'stats' => [
                'sales_count' => $store->sales()->count(),
                'products_count' => $store->products()->count(),
                'customers_count' => $store->customers()->count(),
                'users_count' => $store->users()->count(),
            ]
        ]);
    }

    /**
     * Afficher un magasin
     */
    public function show(Store $store)
    {
        $user = auth()->user();
        
        // Vérifier si l'utilisateur peut voir ce magasin
        if (!$user->can('voir-tous-magasins') && $user->store_id !== $store->id) {
            abort(403, 'Vous n\'avez pas accès à ce magasin.');
        }
        
        $store->load(['users', 'settings']);
        
        $stats = [
            'sales_today' => $store->sales()->whereDate('created_at', today())->count(),
            'sales_month' => $store->sales()->whereMonth('created_at', now()->month)->count(),
            'products_count' => $store->products()->count(),
            'customers_count' => $store->customers()->count(),
            'low_stock_products' => $store->products()->where('quantity', '<=', 5)->count(),
        ];
        
        return view('stores.show', compact('store', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('stores.create');
    }

    /**
     * Enregistrer un nouveau magasin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'tax_number' => 'nullable|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
            'currency' => 'nullable|string|max:3',
            'currency_symbol' => 'nullable|string|max:10',
            'receipt_header' => 'nullable|string|max:1000',
            'receipt_footer' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Upload du logo
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('stores/logos', 'public');
                $validated['logo'] = 'storage/' . $logoPath;
            }

            $store = Store::create($validated);

            // Créer les paramètres par défaut
            $defaultSettings = [
                ['key' => 'low_stock_threshold', 'value' => '5', 'type' => 'integer'],
                ['key' => 'auto_print_receipt', 'value' => 'false', 'type' => 'boolean'],
                ['key' => 'receipt_copies', 'value' => '1', 'type' => 'integer'],
                ['key' => 'enable_barcode_scanner', 'value' => 'true', 'type' => 'boolean'],
                ['key' => 'default_payment_method', 'value' => 'cash', 'type' => 'string'],
            ];

            foreach ($defaultSettings as $setting) {
                $store->settings()->create($setting);
            }

            DB::commit();

            return redirect()->route('stores.show', $store)
                ->with('success', 'Magasin créé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création magasin: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Erreur lors de la création du magasin: ' . $e->getMessage());
        }
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Store $store)
    {
        return view('stores.edit', compact('store'));
    }

    /**
     * Mettre à jour un magasin
     */
    public function update(Request $request, Store $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'tax_number' => 'nullable|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
            'currency' => 'nullable|string|max:3',
            'currency_symbol' => 'nullable|string|max:10',
            'receipt_header' => 'nullable|string|max:1000',
            'receipt_footer' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        try {
            // Upload du nouveau logo
            if ($request->hasFile('logo')) {
                // Supprimer l'ancien logo
                if ($store->logo && file_exists(public_path($store->logo))) {
                    unlink(public_path($store->logo));
                }
                
                $logoPath = $request->file('logo')->store('stores/logos', 'public');
                $validated['logo'] = 'storage/' . $logoPath;
            }

            $store->update($validated);

            return redirect()->route('stores.show', $store)
                ->with('success', 'Magasin mis à jour avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour magasin: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un magasin
     */
    public function destroy(Store $store)
    {
        try {
            // Vérifier s'il y a des utilisateurs
            if ($store->users()->count() > 0) {
                return back()->with('error', 'Impossible de supprimer ce magasin car des utilisateurs y sont rattachés.');
            }

            // Vérifier s'il y a des données
            if ($store->sales()->count() > 0 || $store->products()->count() > 0) {
                return back()->with('error', 'Impossible de supprimer ce magasin car il contient des données.');
            }

            // Supprimer le logo
            if ($store->logo && file_exists(public_path($store->logo))) {
                unlink(public_path($store->logo));
            }

            $store->delete();

            return redirect()->route('stores.index')
                ->with('success', 'Magasin supprimé avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur suppression magasin: ' . $e->getMessage());
            
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Changer de magasin actif
     */
    public function switch(Request $request, Store $store)
    {
        try {
            $user = auth()->user();
            
            // Vérifier si l'utilisateur a accès à ce magasin
            if (!$user->can('voir-tous-magasins') && $user->store_id !== $store->id) {
                return response()->json([
                    'error' => 'Vous n\'avez pas accès à ce magasin.'
                ], 403);
            }

            // Mettre à jour le magasin de l'utilisateur
            $user->update(['store_id' => $store->id]);

            // Réponse selon le type de requête
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Magasin changé avec succès',
                    'store' => $store,
                ]);
            }

            return redirect()->back()
                ->with('success', "Vous êtes maintenant sur le magasin: {$store->name}");

        } catch (\Exception $e) {
            Log::error('Erreur changement magasin: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Erreur lors du changement de magasin'
                ], 500);
            }
            
            return back()->with('error', 'Erreur lors du changement de magasin');
        }
    }

    /**
     * Synchroniser depuis .env
     */
    public function syncFromEnv()
    {
        try {
            $storeName = env('STORE_NAME');
            $storeLogo = env('STORE_LOGO');

            if (!$storeName) {
                return back()->with('error', 'STORE_NAME non défini dans .env');
            }

            // Trouver ou créer le magasin
            $store = Store::firstOrCreate(
                ['name' => $storeName],
                [
                    'logo' => $storeLogo,
                    'is_active' => true,
                    'tax_rate' => config('app.tax_rate', 19.25),
                ]
            );

            return back()->with('success', "Magasin '{$store->name}' synchronisé avec succès!");

        } catch (\Exception $e) {
            Log::error('Erreur sync .env: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la synchronisation');
        }
    }

    /**
     * Stats globales de tous les magasins (Admin)
     */
    public function getStats()
    {
        $this->authorize('voir-tous-magasins');

        $stores = Store::withCount(['users', 'sales', 'products', 'customers'])->get();

        $stats = $stores->map(function ($store) {
            return [
                'id' => $store->id,
                'name' => $store->name,
                'users_count' => $store->users_count,
                'sales_count' => $store->sales_count,
                'products_count' => $store->products_count,
                'customers_count' => $store->customers_count,
                'sales_today' => $store->sales()->whereDate('created_at', today())->count(),
                'revenue_today' => $store->sales()->whereDate('created_at', today())->sum('total_amount'),
                'revenue_month' => $store->sales()->whereMonth('created_at', now()->month)->sum('total_amount'),
            ];
        });

        return response()->json(['stats' => $stats]);
    }

    /**
     * Stats d'un magasin spécifique
     */
    public function getStoreStats(Store $store)
    {
        $user = auth()->user();
        
        if (!$user->can('voir-tous-magasins') && $user->store_id !== $store->id) {
            return response()->json(['error' => 'Accès refusé'], 403);
        }

        return response()->json([
            'store' => $store,
            'stats' => [
                'sales_today' => $store->sales()->whereDate('created_at', today())->count(),
                'sales_month' => $store->sales()->whereMonth('created_at', now()->month)->count(),
                'revenue_today' => $store->sales()->whereDate('created_at', today())->sum('total_amount'),
                'revenue_month' => $store->sales()->whereMonth('created_at', now()->month)->sum('total_amount'),
                'products_count' => $store->products()->count(),
                'customers_count' => $store->customers()->count(),
                'low_stock_products' => $store->products()->where('quantity', '<=', 5)->count(),
            ]
        ]);
    }

    /**
     * Afficher les paramètres d'un magasin
     */
    public function settings(Store $store)
    {
        $store->load('settings');
        return view('stores.settings', compact('store'));
    }

    /**
     * Mettre à jour les paramètres d'un magasin
     */
    public function updateSettings(Request $request, Store $store)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'required',
        ]);

        try {
            foreach ($validated['settings'] as $setting) {
                $store->setSetting($setting['key'], $setting['value']);
            }

            return back()->with('success', 'Paramètres mis à jour avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur update settings: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la mise à jour des paramètres');
        }
    }
<<<<<<< HEAD

        /**
     * Afficher la page de gestion des utilisateurs d'un magasin
     */
    public function users(Store $store)
    {
        // Vérifier les permissions
        $this->authorize('gerer-boutiques');
        
        // Charger les utilisateurs avec leurs rôles
        $store->load(['users.roles']);
        
        return view('stores.users', compact('store'));
    }

    /**
     * Assigner un utilisateur à un magasin
     */
    public function assignUser(Request $request, Store $store)
    {
        // Vérifier les permissions
        $this->authorize('gerer-boutiques');
        
        // Valider les données
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);
        
        try {
            // Récupérer l'utilisateur
            $user = User::findOrFail($validated['user_id']);
            
            // Vérifier si l'utilisateur n'est pas déjà assigné à un autre magasin
            if ($user->store_id && $user->store_id != $store->id) {
                return redirect()->back()->with('error', 'Cet utilisateur est déjà assigné à un autre magasin.');
            }
            
            // Assigner l'utilisateur au magasin
            $user->store_id = $store->id;
            $user->save();
            
            return redirect()->route('stores.users', $store)->with('success', 'Utilisateur assigné avec succès.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation : ' . $e->getMessage());
        }
    }

    /**
     * Retirer un utilisateur d'un magasin
     */
    public function removeUser(Request $request, Store $store)
    {
        // Vérifier les permissions
        $this->authorize('gerer-boutiques');
        
        // Valider les données
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);
        
        try {
            // Récupérer l'utilisateur
            $user = User::findOrFail($validated['user_id']);
            
            // Vérifier que l'utilisateur appartient bien à ce magasin
            if ($user->store_id != $store->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur n\'appartient pas à ce magasin.'
                ], 400);
            }
            
            // Retirer l'utilisateur du magasin
            $user->store_id = null;
            $user->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Utilisateur retiré du magasin avec succès.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur : ' . $e->getMessage()
            ], 500);
        }
    }
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
}