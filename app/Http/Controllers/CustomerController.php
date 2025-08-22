<?php
// app/Http/Controllers/CustomerController.php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\User;
use App\Enums\CustomerStatus;
use App\Services\CustomerService;
use App\Http\Requests\CustomerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomersExport;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-customers')->only(['index', 'show']);
        $this->middleware('permission:create-customers')->only(['create', 'store', 'import', 'handleImport']);
        $this->middleware('permission:edit-customers')->only(['edit', 'update']);
        $this->middleware('permission:delete-customers')->only(['destroy']);
    }

    public function index(Request $request)
    {
        // Filtres de recherche
        $query = Customer::query()->with(['group', 'assignedTo'])
            ->when($request->filled('search'), fn($q) => $q->search($request->search))
            ->when($request->filled('type'), fn($q) => $q->ofType($request->type))
            ->when($request->filled('status'), fn($q) => $q->withStatus($request->status))
            ->when($request->filled('group'), fn($q) => $q->inGroup($request->group));

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $customers = $query->paginate(15)->appends($request->all());

        // Statistiques
        $stats = [
            'total' => Customer::count(),
            'active' => Customer::active()->count(),
            'companies' => Customer::companies()->count(),
            'with_credit' => Customer::withCredit()->count(),
        ];

        $groups = CustomerGroup::active()->get();

        return view('customers.index', compact('customers', 'stats', 'groups'));
    }

    public function create()
    {
        $groups = CustomerGroup::active()->orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('customers.create', compact('groups', 'users'));
    }

    public function store(CustomerRequest $request, CustomerService $customerService)
    {
        try {
            $customer = $customerService->createCustomer($request->validated());

            return redirect()->route('customers.show', $customer)
                           ->with('success', 'Client créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Erreur lors de la création du client: ' . $e->getMessage());
        }
    }

    // AJOUT: Vérification des permissions dans les méthodes
    public function show(Customer $customer)
    {
        $this->authorize('view', $customer);   

        $customer = Customer::with([
            'group', 
            'assignedTo',
            'contacts',
            'interactions' => function ($query) {
                // Eager load the user for each interaction and order them
                $query->with('user')->latest()->limit(10); 
            },
            'documents' => function ($query) {
                // Eager load the uploader for each document
                $query->with('uploadedBy')->latest();
            }
        ])->findOrFail($customer->id);
        
        // You can also pass the stats from the controller
         $clientStats= [
            'total_interactions' => $customer->interactions()->count(),
            'last_contact' => $customer->interactions()
                ->where('status', '!=', 'cancelled')
                ->orderBy('interaction_date', 'desc')
                ->first()?->interaction_date,
            'planned_interactions' => $customer->interactions()
                ->where('status', 'planned')
                ->where('interaction_date', '>=', now())
                ->count(),
            'documents_count' => $customer->documents()->count(),
        ];
        
        return view('customers.show', compact('customer', 'clientStats'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('contacts');
        $groups = CustomerGroup::active()->orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('customers.edit', compact('customer', 'groups', 'users'));
    }

    public function update(CustomerRequest $request, Customer $customer, CustomerService $customerService)
    {
        $this->authorize('update', $customer);

        try {
            $customerService->updateCustomer($customer, $request->validated());

            return redirect()->route('customers.show', $customer)
                           ->with('success', 'Client modifié avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            
            return redirect()->route('customers.index')
                           ->with('success', 'Client supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,block,delete,add_to_group',
            'selected_customers' => 'required|array|min:1',
            'group_id' => 'required_if:action,add_to_group|exists:customer_groups,id'
        ]);

        try {
            $customerIds = $request->selected_customers;
            $count = 0;

            switch ($request->action) {
                case 'activate':
                    $count = Customer::whereIn('id', $customerIds)
                                ->update(['status' => CustomerStatus::ACTIVE]);
                    break;

                case 'deactivate':
                    $count = Customer::whereIn('id', $customerIds)
                                ->update(['status' => CustomerStatus::INACTIVE]);
                    break;

                case 'block':
                    $count = Customer::whereIn('id', $customerIds)
                                ->update(['status' => CustomerStatus::BLOCKED]);
                    break;

                case 'add_to_group':
                    $count = Customer::whereIn('id', $customerIds)
                                ->update(['customer_group_id' => $request->group_id]);
                    break;

                case 'delete':
                    $count = Customer::whereIn('id', $customerIds)->count();
                    Customer::whereIn('id', $customerIds)->delete();
                    break;
            }

            $message = "Action appliquée à {$count} client(s) avec succès.";
            return redirect()->route('customers.index')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                        ->with('error', 'Erreur lors de l\'action groupée: ' . $e->getMessage());
        }
}

    public function export(Request $request)
    {
        try {
            $format = $request->get('format', 'excel');
            $filters = $request->only(['search', 'type', 'status', 'group']);

            if (!in_array($format, ['excel', 'csv'])) {
                throw new \Exception('Format non supporté');
            }

            $filename = 'clients_' . date('Y-m-d_H-i-s');

            return Excel::download(
                new CustomersExport($filters), 
                $filename . '.' . ($format === 'csv' ? 'csv' : 'xlsx'),
                $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
            );

            } catch (\Exception $e) {
                return redirect()->back()
                            ->with('error', 'Erreur lors de l\'export: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for importing customers.
     *
     * @return \Illuminate\View\View
     */
    public function import()
    {
        // You will need to create this view file: resources/views/customers/import.blade.php
        return view('customers.import');
    }

    /**
     * Handle the import of a customer file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx'
        ]);

        // Add your import logic here, for example using a library like Maatwebsite/Excel
        return redirect()->route('customers.index')->with('success', 'Importation des clients démarrée.');
    }

    public function quickStats()
    {
        $stats = [
            'total' => Customer::count(),
            'new_this_month' => Customer::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->count(),
            'active' => Customer::where('status', CustomerStatus::ACTIVE)->count(),
            'with_balance' => Customer::where('current_balance', '>', 0)->count(),
        ];

        return response()->json($stats);
    }

    public function search(Request $request)
    {
        $term = $request->get('q', '');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $customers = Customer::search($term)
                           ->select('id', 'customer_code', 'first_name', 'last_name', 'company_name', 'email', 'type')
                           ->limit(10)
                           ->get()
                           ->map(function ($customer) {
                               return [
                                   'id' => $customer->id,
                                   'text' => $customer->display_name,
                                   'code' => $customer->customer_code,
                                   'type' => $customer->type
                               ];
                           });

        return response()->json($customers);
    }

    public function updateStatus(Customer $customer, Request $request)
    {
        $validated = $request->validate([
            'status' => ['required', new Enum(CustomerStatus::class)]
        ]);

        $customer->update(['status' => $validated['status']]);

        $customer->addInteraction(
            'other',
            'Statut modifié',
            "Statut changé en: {$validated['status']}",
            Auth::id()
        );

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès.'
        ]);
    }
}
