<?php

namespace App\Http\Controllers;

// ... autres use statements

class CustomerController extends Controller
{
    /**
     * Appliquer les middlewares de permission au constructeur.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-clients')->only(['index', 'show', 'search', 'quickStats', 'getCustomerStats', 'searchApi']);
        $this->middleware('can:creer-clients')->only(['create', 'store']);
        $this->middleware('can:modifier-clients')->only(['edit', 'update', 'updateStatus']);
        $this->middleware('can:supprimer-clients')->only('destroy');
        $this->middleware('can:importer-clients')->only(['import', 'handleImport']);
        $this->middleware('can:exporter-clients')->only('export');
        $this->middleware('can:gerer-credit-clients')->only('updateCreditLimit');
    }

    // ... reste du contrôleur (index, create, store, etc.)
}
