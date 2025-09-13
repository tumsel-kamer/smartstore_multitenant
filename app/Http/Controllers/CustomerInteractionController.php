<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerInteraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerInteractionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Appliquer les permissions. Le middleware 'can' gère automatiquement les réponses JSON pour les requêtes API.
        $this->middleware('can:voir-interactions-client')->only(['index', 'show', 'getInteractionStats', 'getRecentInteractions']);
        $this->middleware('can:creer-interactions-client')->only(['create', 'store']);
        $this->middleware('can:modifier-interactions-client')->only(['edit', 'update']);
        $this->middleware('can:supprimer-interactions-client')->only('destroy');
    }

    /**
     * Afficher toutes les interactions d'un client
     */
    public function index(Customer $customer)
    {
        $interactions = $customer->interactions()
            ->with('user')
            ->orderBy('interaction_date', 'desc')
            ->paginate(15);

        return view('customers.interactions.index', compact('customer', 'interactions'));
    }

    /**
     * Afficher le formulaire de création d'interaction
     */
    public function create(Customer $customer)
    {
        $interactionTypes = [
            'call' => 'Appel téléphonique',
            'email' => 'Email',
            'meeting' => 'Réunion',
            'visit' => 'Visite',
            'quote' => 'Devis',
            'complaint' => 'Réclamation',
            'support' => 'Support technique',
            'follow_up' => 'Suivi',
            'other' => 'Autre'
        ];

        $priorities = [
            'low' => 'Faible',
            'normal' => 'Normale',
            'high' => 'Haute',
            'urgent' => 'Urgente'
        ];

        return view('customers.interactions.create', compact('customer', 'interactionTypes', 'priorities'));
    }

    /**
     * Enregistrer une nouvelle interaction
     */
    public function store(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'type' => 'required|in:call,email,meeting,visit,quote,complaint,support,follow_up,other',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'interaction_date' => 'required|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:pending,completed,cancelled',
            'follow_up_date' => 'nullable|date|after:interaction_date',
            'duration_minutes' => 'nullable|integer|min:1|max:1440',
            'outcome' => 'nullable|string|max:500',
            'next_action' => 'nullable|string|max:500'
        ]);

        $validated['customer_id'] = $customer->id;
        $validated['user_id'] = Auth::id();

        $interaction = CustomerInteraction::create($validated);

        return redirect()
            ->route('customers.interactions.show', [$customer, $interaction])
            ->with('success', 'Interaction enregistrée avec succès.');
    }

    /**
     * Afficher une interaction spécifique
     */
    public function show(Customer $customer, CustomerInteraction $interaction)
    {
        // Vérifier que l'interaction appartient au bon client
        if ($interaction->customer_id !== $customer->id) {
            abort(404);
        }

        $interaction->load('user');

        return view('customers.interactions.show', compact('customer', 'interaction'));
    }

    /**
     * Afficher le formulaire d'édition d'interaction
     */
    public function edit(Customer $customer, CustomerInteraction $interaction)
    {
        // Vérifier que l'interaction appartient au bon client
        if ($interaction->customer_id !== $customer->id) {
            abort(404);
        }

        $interactionTypes = [
            'call' => 'Appel téléphonique',
            'email' => 'Email',
            'meeting' => 'Réunion',
            'visit' => 'Visite',
            'quote' => 'Devis',
            'complaint' => 'Réclamation',
            'support' => 'Support technique',
            'follow_up' => 'Suivi',
            'other' => 'Autre'
        ];

        $priorities = [
            'low' => 'Faible',
            'normal' => 'Normale',
            'high' => 'Haute',
            'urgent' => 'Urgente'
        ];

        return view('customers.interactions.edit', compact('customer', 'interaction', 'interactionTypes', 'priorities'));
    }

    /**
     * Mettre à jour une interaction
     */
    public function update(Request $request, Customer $customer, CustomerInteraction $interaction)
    {
        // Vérifier que l'interaction appartient au bon client
        if ($interaction->customer_id !== $customer->id) {
            abort(404);
        }

        $validated = $request->validate([
            'type' => 'required|in:call,email,meeting,visit,quote,complaint,support,follow_up,other',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'interaction_date' => 'required|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:pending,completed,cancelled',
            'follow_up_date' => 'nullable|date|after:interaction_date',
            'duration_minutes' => 'nullable|integer|min:1|max:1440',
            'outcome' => 'nullable|string|max:500',
            'next_action' => 'nullable|string|max:500'
        ]);

        $interaction->update($validated);

        return redirect()
            ->route('customers.interactions.show', [$customer, $interaction])
            ->with('success', 'Interaction mise à jour avec succès.');
    }

    /**
     * Supprimer une interaction
     */
    public function destroy(Customer $customer, CustomerInteraction $interaction)
    {
        // Vérifier que l'interaction appartient au bon client
        if ($interaction->customer_id !== $customer->id) {
            abort(404);
        }

        $interaction->delete();

        return redirect()
            ->route('customers.interactions.index', $customer)
            ->with('success', 'Interaction supprimée avec succès.');
    }

    /**
     * API: Obtenir les statistiques des interactions d'un client
     */
    public function getInteractionStats(Customer $customer)
    {
        $stats = [
            'total' => $customer->interactions()->count(),
            'by_type' => $customer->interactions()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'by_status' => $customer->interactions()
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'recent' => $customer->interactions()
                ->where('interaction_date', '>=', now()->subDays(30))
                ->count(),
            'pending_follow_ups' => $customer->interactions()
                ->where('follow_up_date', '<=', now())
                ->where('status', 'pending')
                ->count()
        ];

        return response()->json($stats);
    }

    /**
     * API: Obtenir les interactions récentes
     */
    public function getRecentInteractions(Customer $customer, Request $request)
    {
        $limit = $request->get('limit', 5);

        $interactions = $customer->interactions()
            ->with('user:id,name')
            ->latest('interaction_date')
            ->take($limit)
            ->get()
            ->map(function ($interaction) {
                return [
                    'id' => $interaction->id,
                    'type' => $interaction->type,
                    'subject' => $interaction->subject,
                    'interaction_date' => $interaction->interaction_date->format('d/m/Y H:i'),
                    'status' => $interaction->status,
                    'priority' => $interaction->priority,
                    'user_name' => $interaction->user->name ?? 'N/A'
                ];
            });

        return response()->json($interactions);
    }
}