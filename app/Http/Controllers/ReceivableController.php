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

        if ($request->filled('overdue')) {
            $query->where('status', 'overdue');
        }

        if ($request->filled('due_this_week')) {
            $query->dueThisWeek();
        }

        if ($request->filled('due_this_month')) {
            $query->dueThisMonth();
        }

        $receivables = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => Receivable::sum('total_amount'),
            'paid' => Receivable::sum('paid_amount'),
            'remaining' => Receivable::sum('remaining_amount'),
            'overdue_count' => Receivable::overdue()->count(),
            'overdue_amount' => Receivable::overdue()->sum('remaining_amount'),
        ];

        return view('receivables.index', compact('receivables', 'stats'));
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