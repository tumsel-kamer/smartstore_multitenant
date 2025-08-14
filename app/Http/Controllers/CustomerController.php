<?php
// app/Http/Controllers/CustomerController.php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Http\Requests\CustomerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomersExport;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-customers')->only(['index', 'show']);
        $this->middleware('permission:create-customers')->only(['create', 'store']);
        $this->middleware('permission:edit-customers')->only(['edit', 'update']);
        $this->middleware('permission:delete-customers')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = Customer::with(['group', 'assignedTo']);

        // Filtres de recherche
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('group')) {
            $query->where('customer_group_id', $request->group);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $customers = $query->paginate(15)->appends($request->all());

        // Statistiques
        $stats = [
            'total' => Customer::count(),
            'active' => Customer::where('status', 'active')->count(),
            'companies' => Customer::where('type', 'company')->count(),
            'with_credit' => Customer::where('credit_limit', '>', 0)->count(),
        ];

        $groups = CustomerGroup::active()->get();

        return view('customers.index', compact('customers', 'stats', 'groups'));
    }

    public function create()
    {
        $groups = CustomerGroup::active()->get();
        $users = \App\Models\User::active()->get();
        
        return view('customers.create', compact('groups', 'users'));
    }

    public function store(CustomerRequest $request)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::create($request->validated());

            // Ajouter les contacts si fournis
            if ($request->has('contacts')) {
                foreach ($request->contacts as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            // Interaction initiale
            $customer->addInteraction(
                'other',
                'Client créé',
                'Nouveau client ajouté au système',
                Auth::id()
            );

            DB::commit();

            return redirect()->route('customers.show', $customer)
                           ->with('success', 'Client créé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Erreur lors de la création du client: ' . $e->getMessage());
        }
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'group',
            'assignedTo',
            'contacts' => function ($query) {
                $query->active()->orderBy('is_primary', 'desc');
            },
            'interactions' => function ($query) {
                $query->with('user')->latest('interaction_date')->limit(10);
            },
            'documents' => function ($query) {
                $query->with('uploadedBy')->latest();
            }
        ]);

        // Statistiques du client
        $clientStats = [
            'total_interactions' => $customer->interactions()->count(),
            'last_contact' => $customer->interactions()
                                     ->completed()
                                     ->latest('interaction_date')
                                     ->first()?->interaction_date,
            'planned_interactions' => $customer->interactions()
                                               ->planned()
                                               ->where('interaction_date', '>=', now())
                                               ->count(),
            'documents_count' => $customer->documents()->count(),
        ];

        return view('customers.show', compact('customer', 'clientStats'));
    }

    public function edit(Customer $customer)
    {
        $groups = CustomerGroup::active()->get();
        $users = \App\Models\User::active()->get();
        
        $customer->load('contacts');
        
        return view('customers.edit', compact('customer', 'groups', 'users'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        try {
            DB::beginTransaction();

            $oldData = $customer->toArray();
            $customer->update($request->validated());

            // Gestion des contacts
            if ($request->has('contacts')) {
                // Supprimer les contacts existants
                $customer->contacts()->delete();
                
                // Ajouter les nouveaux contacts
                foreach ($request->contacts as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            // Log des modifications importantes
            $changes = array_diff_assoc($customer->toArray(), $oldData);
            if (!empty($changes)) {
                $customer->addInteraction(
                    'other',
                    'Informations modifiées',
                    'Modifications: ' . implode(', ', array_keys($changes)),
                    Auth::id()
                );
            }

            DB::commit();

            return redirect()->route('customers.show', $customer)
                           ->with('success', 'Client modifié avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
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
                                   ->update(['status' => 'active']);
                    break;

                case 'deactivate':
                    $count = Customer::whereIn('id', $customerIds)
                                   ->update(['status' => 'inactive']);
                    break;

                case 'block':
                    $count = Customer::whereIn('id', $customerIds)
                                   ->update(['status' => 'blocked']);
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
        $format = $request->get('format', 'excel');
        $filters = $request->only(['search', 'type', 'status', 'group']);

        try {
            $filename = 'clients_' . date('Y-m-d_H-i-s');

            if ($format === 'excel') {
                return Excel::download(
                    new CustomersExport($filters), 
                    $filename . '.xlsx'
                );
            } elseif ($format === 'csv') {
                return Excel::download(
                    new CustomersExport($filters), 
                    $filename . '.csv',
                    \Maatwebsite\Excel\Excel::CSV
                );
            }

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de l\'export: ' . $e->getMessage());
        }
    }

    public function quickStats()
    {
        $stats = [
            'total' => Customer::count(),
            'new_this_month' => Customer::whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)
                                      ->count(),
            'active' => Customer::where('status', 'active')->count(),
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
        $request->validate([
            'status' => 'required|in:active,inactive,blocked'
        ]);

        $customer->update(['status' => $request->status]);

        $customer->addInteraction(
            'other',
            'Statut modifié',
            "Statut changé en: {$request->status}",
            auth()->id()
        );

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès.'
        ]);
    }
}
