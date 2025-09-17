<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Customer;
use App\Models\Product;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Requests\UpdateQuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class QuoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:creer-devis')->only(['create', 'store']);
        $this->middleware('can:voir-devis')->only(['index', 'show']);
    }

    /**
     * Afficher la liste des devis
     */
    public function index(Request $request)
    {
        $query = Quote::with(['customer', 'user', 'items'])
                     ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('quote_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('quote_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quote_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $quotes = $query->paginate(20);

        // Données pour les filtres
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $statuses = [
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'expired' => 'Expiré',
            'converted' => 'Converti'
        ];

        return view('quotes.index', compact('quotes', 'customers', 'statuses'));
    }

    /**
     * Afficher le formulaire de création d'un devis
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);
        $products = Product::where('status', 'active')
                          ->where('quantity', '>', 0)
                          ->orderBy('name')
                          ->get(['id', 'name', 'code', 'selling_price', 'quantity']);

        return view('quotes.create', compact('customers', 'products'));
    }

    /**
     * Enregistrer un nouveau devis
     */
    public function store(StoreQuoteRequest $request)
    {
        try {
            DB::beginTransaction();

            $validatedData = $request->validated();

            // Créer le devis
            $quote = Quote::create([
                'customer_id' => $validatedData['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'quote_date' => $validatedData['quote_date'] ?? now(),
                'valid_until' => $validatedData['valid_until'] ?? now()->addDays(30),
                'status' => 'pending',
                'subtotal_amount' => $validatedData['subtotal_amount'],
                'discount_amount' => $validatedData['discount_amount'] ?? 0,
                'tax_amount' => $validatedData['tax_amount'],
                'total_amount' => $validatedData['total_amount'],
                'notes' => $validatedData['notes'] ?? null,
                'terms' => $validatedData['terms'] ?? 'Devis valable 30 jours. Prix en FCFA TTC.',
                'payment_terms' => $validatedData['payment_terms'] ?? 'Paiement à la commande',
            ]);

            // Ajouter les articles
            foreach ($validatedData['items'] as $itemData) {
                $quote->items()->create([
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                    'discount_amount' => $itemData['discount_amount'] ?? 0,
                    'discount_percentage' => $itemData['discount_percentage'] ?? 0,
                    'description' => $itemData['description'] ?? null,
                ]);
            }

            $applyTax = $request->boolean('apply_tax', true); // true par défaut
            $taxAmount = $applyTax ? $validatedData['tax_amount'] : 0;

            DB::commit();

            // Si impression demandée
            if ($request->get('print_quote')) {
                $printUrl = route('quotes.print', $quote);
                return redirect()->route('quotes.show', $quote)
                    ->with('success', 'Devis créé avec succès!')
                    ->with('print_quote', $printUrl);
            }

            return redirect()->route('quotes.show', $quote)
                ->with('success', 'Devis créé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création devis: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du devis: ' . $e->getMessage());
        }
    }

    /**
     * Afficher un devis
     */
    public function show(Quote $quote)
    {
        $this->authorize('view', $quote);
        
        $quote->load(['customer', 'user', 'items.product']);
        
        return view('quotes.show', compact('quote'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Quote $quote)
    {
        $this->authorize('update', $quote);

        if ($quote->status === 'converted') {
            return redirect()->route('quotes.show', $quote)
                ->with('error', 'Impossible de modifier un devis déjà converti en vente.');
        }

        $quote->load('items.product');
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);
        $products = Product::where('status', 'active')
                          ->orderBy('name')
                          ->get(['id', 'name', 'code', 'selling_price', 'quantity']);

        return view('quotes.edit', compact('quote', 'customers', 'products'));
    }

    /**
     * Mettre à jour un devis
     */
    public function update(UpdateQuoteRequest $request, Quote $quote)
    {
        $this->authorize('update', $quote);

        if ($quote->status === 'converted') {
            return redirect()->route('quotes.show', $quote)
                ->with('error', 'Impossible de modifier un devis déjà converti en vente.');
        }

        try {
            DB::beginTransaction();

            $validatedData = $request->validated();

            // Mettre à jour le devis
            $quote->update([
                'customer_id' => $validatedData['customer_id'] ?? null,
                'quote_date' => $validatedData['quote_date'],
                'valid_until' => $validatedData['valid_until'],
                'subtotal_amount' => $validatedData['subtotal_amount'],
                'discount_amount' => $validatedData['discount_amount'] ?? 0,
                'tax_amount' => $validatedData['tax_amount'],
                'total_amount' => $validatedData['total_amount'],
                'notes' => $validatedData['notes'] ?? null,
                'terms' => $validatedData['terms'],
                'payment_terms' => $validatedData['payment_terms'],
            ]);

            // Supprimer les anciens items
            $quote->items()->delete();

            // Ajouter les nouveaux items
            foreach ($validatedData['items'] as $itemData) {
                $quote->items()->create([
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                    'discount_amount' => $itemData['discount_amount'] ?? 0,
                    'discount_percentage' => $itemData['discount_percentage'] ?? 0,
                    'description' => $itemData['description'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('quotes.show', $quote)
                ->with('success', 'Devis mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour devis: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un devis
     */
    public function destroy(Quote $quote)
    {
        $this->authorize('delete', $quote);

        if ($quote->status === 'converted') {
            return redirect()->route('quotes.index')
                ->with('error', 'Impossible de supprimer un devis déjà converti en vente.');
        }

        try {
            $quote->delete();
            
            return redirect()->route('quotes.index')
                ->with('success', 'Devis supprimé avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur suppression devis: ' . $e->getMessage());
            
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Imprimer un devis
     */
    public function print(Quote $quote)
    {
        $this->authorize('view', $quote);
        
        $quote->load(['customer', 'user', 'items.product']);
        
        return view('quotes.print', compact('quote'));
    }

    /**
     * Convertir un devis en vente
     */
    public function convertToSale(Request $request, Quote $quote)
    {
        $this->authorize('update', $quote);

        if ($quote->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les devis en attente peuvent être convertis.'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Vérifier les stocks
            foreach ($quote->items as $item) {
                if ($item->product->quantity < $item->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stock insuffisant pour {$item->product->name}"
                    ], 400);
                }
            }

            // Convertir en vente
            $sale = $quote->convertToSale([
                'payment_method' => $request->get('payment_method', 'cash'),
            ]);

            // Mettre à jour les stocks
            foreach ($quote->items as $item) {
                $item->product->decrement('quantity', $item->quantity);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Devis converti en vente avec succès!',
                'sale_url' => route('sales.show', $sale)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur conversion devis: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la conversion: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Changer le statut d'un devis
     */
    public function updateStatus(Request $request, Quote $quote)
    {
        $this->authorize('update', $quote);

        $request->validate([
            'status' => 'required|in:pending,approved,rejected,expired'
        ]);

        $quote->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès!'
        ]);
    }

    /**
     * Recherche de produits pour les devis
     */
    public function searchProducts(Request $request)
    {
        $query = trim($request->get('q', ''));
        
        if (empty($query)) {
            return response()->json([]);
        }

        $products = Product::where('status', 'active')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('code', 'LIKE', "%{$query}%")
                  ->orWhere('barcode', 'LIKE', "%{$query}%");
            })
            ->select(['id', 'name', 'code', 'selling_price', 'quantity'])
            ->limit(20)
            ->get();

        $results = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code ?? '',
                'selling_price' => (float) $product->selling_price,
                'stock_quantity' => $product->quantity,
                'formatted_price' => number_format($product->selling_price, 0, ',', ' ') . ' FCFA',
            ];
        });

        return response()->json($results->values()->toArray());
    }
}