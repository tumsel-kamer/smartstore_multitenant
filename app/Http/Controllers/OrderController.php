<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Affiche le formulaire de création d'une nouvelle commande.
     */
    public function create(): View
    {
        // Récupérer tous les clients actifs pour les afficher dans le formulaire
        $customers = Customer::where('status', 'active')->orderBy('name')->get();

        return view('orders.create', compact('customers'));
    }

    /**
     * Stocke une nouvelle commande dans la base de données.
     */
    public function store(Request $request)
    {
        // La logique pour enregistrer la commande sera ajoutée ici
        // ...
    }
}