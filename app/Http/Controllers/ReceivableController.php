<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceivableController extends Controller
{
    /**
     * Appliquer les permissions
     */
    public function __construct()
    {
        // ✅ Protéger les actions sensibles
        $this->middleware('can:gerer-creances')->only([
            'create', 'store', 'edit', 'update', 'destroy', 
            'storePayment', 'cancel', 'sendReminder'
        ]);
        
        // Index et show sont en lecture seule
        $this->middleware('can:voir-creances')->only(['index', 'show']);
    }
    
    /**
     * Liste des créances
     * @param Request $request
    */
    public function index(Request $request)
    {
        $query = Receivable::with(['customer', 'sale', 'payments'])
            ->latest();

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('min_amount')) {
            $query->where('total_amount', '>=', $request->min_amount);
        }

        if ($request->filled('max_amount')) {
            $query->where('total_amount', '<=', $request->max_amount);
        }

        if ($request->filled('overdue')) {
            $query->where('status', 'overdue');
        }

        if ($request->filled('due_this_week')) {
            $query->dueThisWeek();
        }

        if ($request->filled('due_this_month')) {
            $query->dueThisMonth();
        }

        // Récupérer les créances paginées
        $receivables = $query->paginate(20)->withQueryString();

        // Statistiques GLOBALES (toutes les créances)
        $pendingAmount = Receivable::where('status', 'pending')->sum('remaining_amount');
        $overdueAmount = Receivable::where('status', 'overdue')->sum('remaining_amount');
        $paidAmount = Receivable::where('status', 'paid')->sum('total_amount');
        $totalReceivables = Receivable::count();

        // Statistiques FILTRÉES (si des filtres sont appliqués)
        $filteredTotal = 0;
        $filteredPaid = 0;
        $filteredRemaining = 0;
        $filteredCount = 0;

        if ($request->hasAny(['status', 'customer_id', 'min_amount', 'max_amount'])) {
            // Recréer la même requête pour les totaux
            $filteredQuery = Receivable::query();
            
            if ($request->filled('status')) {
                $filteredQuery->where('status', $request->status);
            }
            if ($request->filled('customer_id')) {
                $filteredQuery->where('customer_id', $request->customer_id);
            }
            if ($request->filled('min_amount')) {
                $filteredQuery->where('total_amount', '>=', $request->min_amount);
            }
            if ($request->filled('max_amount')) {
                $filteredQuery->where('total_amount', '<=', $request->max_amount);
            }

            $filteredTotal = $filteredQuery->sum('total_amount');
            $filteredPaid = $filteredQuery->sum('paid_amount');
            $filteredRemaining = $filteredQuery->sum('remaining_amount');
            $filteredCount = $filteredQuery->count();
        }

        // Liste des clients pour le filtre
        $customers = Customer::orderBy('name')->get();

        return view('receivables.index', compact(
            'receivables',
            'pendingAmount',
            'overdueAmount',
            'paidAmount',
            'totalReceivables',
            'filteredTotal',
            'filteredPaid',
            'filteredRemaining',
            'filteredCount',
            'customers'
        ));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $sales = Sale::where('payment_status', '!=', 'paid')
            ->with('customer')
            ->latest()
            ->get();

        return view('receivables.create', compact('customers', 'sales'));
    }

    /**
     * Enregistrer une nouvelle créance
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'total_amount' => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->user()->id;
        $validated['paid_amount'] = 0;
        $validated['remaining_amount'] = $validated['total_amount'];
        $validated['status'] = 'pending';

        $receivable = Receivable::create($validated);

        return redirect()
            ->route('receivables.show', $receivable)
            ->with('success', 'Créance créée avec succès.');
    }

    /**
     * Afficher les détails d'une créance
     */
    public function show(Receivable $receivable)
    {
        $receivable->load(['customer', 'sale', 'payments.bankAccount', 'payments.creator']);

        return view('receivables.show', compact('receivable'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Receivable $receivable)
    {
        $customers = Customer::orderBy('name')->get();
        $sales = Sale::where('payment_status', '!=', 'paid')
            ->with('customer')
            ->latest()
            ->get();

        return view('receivables.edit', compact('receivable', 'customers', 'sales'));
    }

    /**
     * Mettre à jour une créance
     */
    public function update(Request $request, Receivable $receivable)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'total_amount' => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = auth()->id();

        $receivable->update($validated);

        return redirect()
            ->route('receivables.show', $receivable)
            ->with('success', 'Créance mise à jour avec succès.');
    }

    /**
     * Supprimer une créance
     */
    public function destroy(Receivable $receivable)
    {
        if ($receivable->payments()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une créance avec des paiements.');
        }

        $receivable->delete();

        return redirect()
            ->route('receivables.index')
            ->with('success', 'Créance supprimée avec succès.');
    }

    /**
     * Enregistrer un paiement
     */
    public function storePayment(Request $request, Receivable $receivable)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $receivable->remaining_amount,
            'payment_method' => 'required|in:cash,bank_transfer,check,mobile_money,card,other',
            'payment_date' => 'required|date',
            'transaction_reference' => 'nullable|string',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        DB::transaction(function () use ($receivable, $validated) {
            $receivable->addPayment($validated);
        });

        return back()->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Annuler une créance
     */
    public function cancel(Receivable $receivable)
    {
        if ($receivable->paid_amount > 0) {
            return back()->with('error', 'Impossible d\'annuler une créance partiellement payée.');
        }

        $receivable->update([
            'status' => 'cancelled',
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Créance annulée avec succès.');
    }

    /**
     * Envoyer une relance
     */
    public function sendReminder(Receivable $receivable)
    {
        $receivable->increment('reminder_count');
        $receivable->update([
            'last_reminder_date' => now(),
            'updated_by' => auth()->id(),
        ]);

        // TODO: Implémenter l'envoi d'email/SMS

        return back()->with('success', 'Relance envoyée avec succès.');
    }
}