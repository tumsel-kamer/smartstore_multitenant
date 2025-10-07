<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use App\Models\Customer;
use App\Models\User;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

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

    /**
     * Display a listing of the resource.
     * Handles both initial page load and AJAX requests for filtering/pagination.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Customer::with(['group', 'assignedTo'])->latest();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $customers = $query->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return view('customers.partials.table', compact('customers'));
        }

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        // Fetch data needed for the form's dropdowns.
        // The view 'customers.create' expects $groups and $users.
        $groups = CustomerGroup::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('customers.create', compact('groups', 'users'));
    }

    /**
     * Store a newly created customer in storage.
     *
     * @param \App\Http\Requests\StoreCustomerRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        try {
            $customer = Customer::createWithRelations($request->validated());

            return redirect()->route('customers.show', $customer)
                ->with('success', 'Client créé avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création du client: ' . $e->getMessage(), ['request' => $request->all()]);
            
            // Redirect back to the create form instead of trying to show a customer that doesn't exist
            return redirect()->route('customers.create')
                ->with('error', 'Une erreur est survenue lors de la création du client.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Customer $customer
     * @return \Illuminate\View\View
     */
    public function show(Customer $customer): View
    {
        // Eager load relations for performance
        $customer->load([
            'group',
            'assignedTo',
            'contacts',
            'documents.user',
            'interactions' => fn($q) => $q->with('user')->latest('interaction_date')->limit(10)
        ]);

        // The view 'customers.show' expects $clientStats
        $clientStats = [
            'total_interactions' => $customer->interactions()->count(),
            'last_contact' => $customer->interactions()->latest('interaction_date')->first()?->interaction_date,
            'planned_interactions' => $customer->interactions()->where('status', 'pending')->whereDate('follow_up_date', '>=', now())->count(),
            'documents_count' => $customer->documents()->count(),
        ];

        return view('customers.show', compact('customer', 'clientStats'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Customer $customer
     * @return \Illuminate\View\View
     */
    public function edit(Customer $customer): View
    {
        $customer->load('contacts'); // Load contacts for the form
        $groups = CustomerGroup::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('customers.edit', compact('customer', 'groups', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\UpdateCustomerRequest $request
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        try {
            $customer->updateWithRelations($request->validated());

            return redirect()->route('customers.show', $customer)
                ->with('success', 'Client mis à jour avec succès.');
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la mise à jour du client #{$customer->id}: " . $e->getMessage(), ['request' => $request->all()]);
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour du client.')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        // Add logic to check for related orders/invoices before deleting if necessary
        $customer->delete();

        // The view expects a JSON response for AJAX deletion
        return response()->json(['success' => true, 'message' => 'Client supprimé avec succès.']);
    }

    /**
     * Show the import form
     */
    public function import(): View
    {
        return view('customers.import');
    }

    /**
     * Handle the import process
     */
    public function handleImport(Request $request): RedirectResponse
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,xlsx|max:2048'
        ]);

        try {
            // Add your import logic here
            // This is a basic example - you'll need to implement the actual import logic
            
            return redirect()->route('customers.index')
                ->with('success', 'Import réalisé avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'import des clients: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de l\'import.')->withInput();
        }
    }

    /**
     * Afficher la page de suivi des créances clients.
     */
    public function receivables(): View
    {
        // Logique pour récupérer les créances clients
        $customersWithReceivables = Customer::where('current_balance', '>', 0)
            ->with('group')
            ->orderBy('current_balance', 'desc')
            ->get();

        return view('customers.receivables', compact('customersWithReceivables'));
    }

    /**
     * Enregistre un paiement pour un client et met à jour son solde.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePayment(Request $request, Customer $customer)
    {
        // Valider les données reçues du formulaire
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Mettre à jour le solde du client
            $customer->current_balance -= $validated['amount'];
            $customer->save();

            // Ici, vous devriez aussi enregistrer la transaction dans une table `payments`
            // pour garder un historique. Pour l'instant, nous nous concentrons sur la mise à jour du solde.
            // Exemple:
            // Payment::create([
            //     'customer_id' => $customer->id,
            //     'amount' => $validated['amount'],
            //     ...etc
            // ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Paiement enregistré avec succès.', 'new_balance' => $customer->current_balance]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Export customers
     */
    public function export(Request $request)
    {
        try {
            // Add your export logic here
            // This is a basic example - you'll need to implement the actual export logic
            
            $customers = Customer::with(['group', 'assignedTo'])->get();
            
            // Return a basic CSV export as an example
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="customers_export.csv"'
            ];

            return response()->stream(function() use ($customers) {
                $file = fopen('php://output', 'w');
                
                // CSV headers
                fputcsv($file, [
                    'Code Client',
                    'Type',
                    'Nom',
                    'Prénom', 
                    'Nom de famille',
                    'Entreprise',
                    'Email',
                    'Téléphone',
                    'Statut',
                    'Groupe'
                ]);

                // Data rows
                foreach ($customers as $customer) {
                    fputcsv($file, [
                        $customer->customer_code,
                        $customer->type,
                        $customer->name,
                        $customer->first_name,
                        $customer->last_name,
                        $customer->company_name,
                        $customer->email,
                        $customer->phone,
                        $customer->status->value,
                        $customer->group?->name
                    ]);
                }
                
                fclose($file);
            }, 200, $headers);
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'export des clients: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de l\'export.');
        }
    }

    /**
     * Search customers (for forms/dropdowns)
     */
    public function search(Request $request)
    {
        $term = $request->get('term', '');
        
        $customers = Customer::search($term)
            ->with(['group'])
            ->limit(20)
            ->get()
            ->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'text' => $customer->display_name,
                    'customer_code' => $customer->customer_code,
                    'type' => $customer->type,
                    'group' => $customer->group?->name
                ];
            });

        return response()->json($customers);
    }

    /**
     * Get quick statistics
     */
    public function quickStats()
    {
        $stats = [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::active()->count(),
            'companies' => Customer::companies()->count(),
            'individuals' => Customer::individuals()->count(),
            'with_credit' => Customer::withCredit()->count(),
            'recent_signups' => Customer::where('created_at', '>=', now()->subDays(30))->count()
        ];

        return response()->json($stats);
    }

    /**
     * Get customer statistics
     */
    public function getCustomerStats(Customer $customer)
    {
        $stats = [
            'total_orders' => $customer->orders()->count(),
            'total_sales' => $customer->sales()->count(),
            'total_revenue' => $customer->sales()->sum('total_amount'),
            'total_interactions' => $customer->interactions()->count(),
            'total_documents' => $customer->documents()->count(),
            'last_interaction' => $customer->interactions()
                ->latest('interaction_date')
                ->first()?->interaction_date,
            'pending_follow_ups' => $customer->interactions()
                ->where('follow_up_date', '<=', now())
                ->where('status', 'pending')
                ->count()
        ];

        return response()->json($stats);
    }

    /**
     * Update customer credit limit
     */
    public function updateCreditLimit(Request $request, Customer $customer): RedirectResponse
    {
        $request->validate([
            'credit_limit' => 'required|numeric|min:0'
        ]);

        try {
            $customer->update(['credit_limit' => $request->credit_limit]);
            
            return back()->with('success', 'Limite de crédit mise à jour avec succès.');
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la mise à jour de la limite de crédit du client #{$customer->id}: " . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }

    /**
     * Update customer status
     */
    public function updateStatus(Request $request, Customer $customer): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:active,inactive,blocked'
        ]);

        try {
            $customer->update(['status' => $request->status]);
            
            return back()->with('success', 'Statut du client mis à jour avec succès.');
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la mise à jour du statut du client #{$customer->id}: " . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }

    /**
     * API search for customers (for AJAX requests)
     */
    public function searchApi(Request $request)
    {
        $term = $request->get('q', '');
        $limit = $request->get('limit', 10);
        
        $customers = Customer::search($term)
            ->with(['group'])
            ->limit($limit)
            ->get()
            ->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'customer_code' => $customer->customer_code,
                    'name' => $customer->display_name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'type' => $customer->type,
                    'status' => $customer->status->value,
                    'group' => $customer->group?->name,
                    'credit_limit' => $customer->credit_limit,
                    'current_balance' => $customer->current_balance
                ];
            });

        return response()->json($customers);
    }
}
