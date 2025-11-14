<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use App\Models\Customer;
use App\Models\User;
use App\Enums\CustomerStatus; // ✅ IMPORTANT
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\StoreCustomerPaymentRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Notifications\PaymentReminderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Exports\CustomersTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    /**
     * Appliquer les middlewares de permission au constructeur.
     */
    public function __construct()
    {
        // Ajout des permissions pour les nouvelles fonctionnalités
        $this->middleware('auth');
        $this->middleware('can:voir-clients')->only(['index', 'show', 'search', 'quickStats', 'getCustomerStats', 'searchApi']);
        $this->middleware('can:creer-clients')->only(['create', 'store', 'quickStore']);
        $this->middleware('can:creer-clients')->only(['create', 'store']);
        $this->middleware('can:modifier-clients')->only(['edit', 'update', 'updateStatus']);
        $this->middleware('can:supprimer-clients')->only('destroy');
        $this->middleware('can:importer-clients')->only(['import', 'handleImport']);
        $this->middleware('can:exporter-clients')->only(['export', 'downloadTemplate']);
        $this->middleware('can:gerer-credit-clients')->only('updateCreditLimit');
        // Permission pour voir et gérer les créances
        $this->middleware('can:gerer-creances-clients')->only(['receivables', 'storePayment', 'sendReminder']);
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
            'documents.uploadedBy', 
            'interactions' => fn($q) => $q->with('user')->latest('interaction_date')->limit(10)
        ]);

        $clientStats = $customer->stats; // Utilisation de l'accesseur 'stats' pour la performance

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
     * Store a quick customer from quote creation modal
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function quickStore(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500'
        ]);

        try {
            // Déterminer le type en fonction des données fournies
            $type = $request->filled('company') ? 'company' : 'individual';
            
            $customerData = [
                'type' => $type,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => CustomerStatus::ACTIVE, // Utiliser l'enum
            ];

            // Remplir les champs selon le type
            if ($type === 'company') {
                $customerData['company_name'] = $request->company ?: $request->name;
                $customerData['name'] = $request->company ?: $request->name;
            } else {
                // Pour un particulier, diviser le nom si possible
                $nameParts = explode(' ', trim($request->name), 2);
                $customerData['first_name'] = $nameParts[0];
                $customerData['last_name'] = $nameParts[1] ?? '';
                $customerData['name'] = $request->name;
            }

            $customer = Customer::create($customerData);

            return response()->json([
                'success' => true,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'company' => $customer->company_name,
                    'address' => $customer->address
                ],
                'message' => 'Client créé avec succès'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Erreur quickStore customer: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du client: ' . $e->getMessage()
            ], 500);
        }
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
            'import_file' => 'required|file|mimes:csv,xlsx,xls|max:2048',
            'update_existing' => 'sometimes|boolean',
            'send_notification' => 'sometimes|boolean'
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
     * Télécharger le template d'importation
     *
     * @param \Illuminate\Http\Request $request
     * @return BinaryFileResponse
     */
    public function downloadTemplate(Request $request): BinaryFileResponse
    {
        $format = $request->get('format', 'xlsx');
        
        $filename = 'customers-import-template.' . $format;
        
        if ($format === 'csv') {
            $csvPath = storage_path('app/templates/customers-template.csv');
            
            // Vérifier si le fichier CSV existe, sinon le créer
            if (!file_exists($csvPath)) {
                $this->createCsvTemplate($csvPath);
            }
            
            return response()->download(
                $csvPath,
                $filename,
                ['Content-Type' => 'text/csv']
            );
        }
        
        return Excel::download(new CustomersTemplateExport, $filename);
    }

    /**
     * Créer le fichier CSV template s'il n'existe pas
     *
     * @param string $filePath
     * @return void
     */
    private function createCsvTemplate(string $filePath): void
    {
        $directory = dirname($filePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $data = [
            ['type', 'first_name', 'last_name', 'company_name', 'email', 'phone', 'mobile', 'address', 'city', 'postal_code', 'country'],
            ['individual', 'John', 'Doe', '', 'john.doe@example.com', '+33123456789', '+33612345678', '123 Rue Example', 'Paris', '75001', 'France'],
            ['company', '', '', 'Entreprise ABC', 'contact@entreprise-abc.com', '+33198765432', '+33698765432', '456 Avenue Test', 'Lyon', '69002', 'France'],
            ['individual', 'Marie', 'Martin', '', 'marie.martin@example.com', '+33155556666', '+33655556666', '789 Boulevard Sample', 'Marseille', '13001', 'France']
        ];

        $file = fopen($filePath, 'w');
        foreach ($data as $row) {
            fputcsv($file, $row);
        }
        fclose($file);
    }

    /**
     * Afficher la page de suivi des créances clients.
     */
    public function receivables(Request $request): View
    {
        // Récupère les clients avec un solde (créance) positif.
        // Le tri se fait par le montant le plus élevé.
        $customersWithReceivables = Customer::where('current_balance', '>', 0)
            ->with('group') // Eager-loading pour la performance
            ->orderBy('current_balance', 'desc')
            ->get();

        return view('customers.receivables', compact('customersWithReceivables'));
    }

    /**
     * Enregistre un paiement pour un client et met à jour son solde.
     *
     * @param \App\Http\Requests\StoreCustomerPaymentRequest $request
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePayment(StoreCustomerPaymentRequest $request, Customer $customer)
    {
        $validated = $request->validated();

        try {
            // Utiliser une transaction pour garantir l'intégrité des données.
            // Si une erreur survient, tout est annulé.
            DB::transaction(function () use ($customer, $validated) {
                // Mettre à jour le solde du client
                $customer->current_balance -= $validated['amount'];
                $customer->save();

                // Enregistrer l'historique du paiement
                $customer->payments()->create([
                    'paid_amount' => $validated['amount'],
                    'total_amount' => $validated['amount'], // Pour un paiement simple, total = paid
                    'payment_method' => $validated['payment_method'],
                    'payment_date' => $validated['payment_date'], 
                    'notes' => $validated['notes'] ?? null,
                    'user_id' => auth()->id(),
                    'status' => 'completed', // Le paiement est considéré comme complété
                ]);
            });

            return response()->json([
                'success' => true, 
                'message' => 'Paiement enregistré avec succès.', 
                'new_balance' => $customer->current_balance
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'enregistrement du paiement: ' . $e->getMessage(), ['customer_id' => $customer->id, 'data' => $validated]);
            return response()->json(['success' => false, 'message' => 'Erreur lors de l\'enregistrement du paiement.'], 500);
        }
    }

    /**
     * Envoie un rappel de paiement par email au client.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendReminder(Request $request, Customer $customer)
    {
        if (!$customer->email) {
            return response()->json(['success' => false, 'message' => 'Le client n\'a pas d\'adresse email enregistrée.'], 422);
        }

        if ($customer->current_balance <= 0) {
            return response()->json(['success' => false, 'message' => 'Le client n\'a pas de solde impayé.'], 422);
        }

        try {
            $customer->notify(new PaymentReminderNotification($customer));
            
            // Optionnel : enregistrer cette action comme une interaction
            $customer->addInteraction('email', 'Rappel de paiement', 'Envoi d\'un rappel pour un solde de ' . $customer->current_balance . ' FCFA.', auth()->id());

            return response()->json(['success' => true, 'message' => 'Rappel de paiement envoyé avec succès à ' . $customer->name]);
        } catch (\Exception $e) {
            \Log::error('Erreur envoi rappel email: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur lors de l\'envoi de l\'email. Veuillez vérifier votre configuration.'], 500);
        }
    }

    /**
     * Export customers
     */
    public function export(Request $request)
    {
        try {
            // Récupérer les clients avec les relations
            $query = Customer::with(['group', 'assignedTo']);

            // Appliquer les filtres depuis les query parameters (GET)
            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('first_name', 'like', '%' . $request->search . '%')
                    ->orWhere('last_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
                });
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $customers = $query->get();

            // Générer le CSV
            $filename = 'customers_export_' . date('Y-m-d_His') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0'
            ];

            return response()->stream(function() use ($customers) {
                $file = fopen('php://output', 'w');

                // BOM UTF-8 pour Excel
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // En-têtes CSV
                fputcsv($file, [
                    'Code Client',
                    'Type',
                    'Nom complet',
                    'Email',
                    'Téléphone',
                    'Ville',
                    'Statut',
                    'Groupe',
                    'Créé le'
                ]);

                // Données
                foreach ($customers as $customer) {
                    fputcsv($file, [
                        $customer->customer_code ?? '',
                        $customer->type === 'company' ? 'Entreprise' : 'Particulier',
                        $customer->display_name ?? '',
                        $customer->email ?? '',
                        $customer->phone ?? '',
                        $customer->city ?? '',
                        $customer->status?->value ?? '',
                        $customer->group?->name ?? '',
                        $customer->created_at?->format('d/m/Y H:i') ?? ''
                    ]);
                }

                fclose($file);
            }, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('Erreur export clients: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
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