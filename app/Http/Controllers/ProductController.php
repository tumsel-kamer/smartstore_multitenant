<?php

namespace App\Http\Controllers;

// ... autres use statements

class ProductController extends Controller
{
    /**
     * Appliquer les middlewares de permission au constructeur.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-produits')->only(['index', 'show', 'searchApi', 'getSuggestionsApi']);
        $this->middleware('can:creer-produits')->only(['create', 'store']);
        $this->middleware('can:modifier-produits')->only(['edit', 'update']);
        $this->middleware('can:supprimer-produits')->only(['destroy', 'trashed', 'restore', 'forceDelete']);
        $this->middleware('can:gerer-stock-produits')->only('adjustStock');
    }

    // ... reste du contrôleur (index, create, store, etc.)
}