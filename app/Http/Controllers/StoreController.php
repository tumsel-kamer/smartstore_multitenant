<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:gerer-parametres-generaux')->except(['index', 'show', 'switch']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::withCount('users')->paginate(15);
        return view('stores.index', compact('stores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'timezone' => 'required|string',
            'is_active' => 'boolean',
        ]);

        // Gérer l'upload du logo
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Store::create($validated);

        return redirect()->route('stores.index')
            ->with('success', 'Boutique créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Store $store)
    {
        $store->load('users');
        return view('stores.show', compact('store'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Store $store)
    {
        return view('stores.edit', compact('store'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Store $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'timezone' => 'required|string',
            'is_active' => 'boolean',
        ]);

        // Gérer l'upload du nouveau logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo
            if ($store->logo && Storage::disk('public')->exists($store->logo)) {
                Storage::disk('public')->delete($store->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $store->update($validated);

        return redirect()->route('stores.index')
            ->with('success', 'Boutique mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Store $store)
    {
        // Vérifier qu'aucun utilisateur n'est lié à cette boutique
        if ($store->users()->count() > 0) {
            return redirect()->route('stores.index')
                ->with('error', 'Impossible de supprimer cette boutique car des utilisateurs y sont associés.');
        }

        $store->delete();

        return redirect()->route('stores.index')
            ->with('success', 'Boutique supprimée avec succès.');
    }

    /**
     * Switch the active store for the current user.
     */
    public function switch(Store $store)
    {
        if (!$store->is_active) {
            return redirect()->back()
                ->with('error', 'Cette boutique est inactive.');
        }

        auth()->user()->update(['store_id' => $store->id]); // Fixed: The method 'user()' was not called on the 'auth()' helper.

        return redirect()->route('dashboard')
            ->with('success', "Vous êtes maintenant sur la boutique : {$store->name}");
    }
}
