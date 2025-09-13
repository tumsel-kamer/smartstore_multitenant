<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use App\Models\Customer;
use App\Models\User;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\Request;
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
            return back()->with('error', 'Une erreur est survenue lors de la création du client.')->withInput();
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
}
