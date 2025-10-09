<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Quote::with('customer')->latest();
        
        // Filtrer par type de document si spécifié
        if ($request->has('type') && in_array($request->type, ['devis', 'proforma'])) {
            $query->where('document_type', $request->type);
        }
        
        // Filtrer par statut
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Recherche
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        $quotes = $query->paginate(20);
        
        return view('quotes.index', compact('quotes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        
        return view('quotes.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_type' => 'required|in:devis,proforma',
            'reference' => 'required|string|max:255|unique:quotes,reference',
            'customer_id' => 'required|exists:customers,id',
            'date' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ], [
            'document_type.required' => 'Le type de document est requis',
            'reference.required' => 'La référence est requise',
            'reference.unique' => 'Cette référence existe déjà',
            'customer_id.required' => 'Veuillez sélectionner un client',
            'customer_id.exists' => 'Le client sélectionné n\'existe pas',
            'date.required' => 'La date est requise',
            'valid_until.required' => 'La date de validité est requise',
            'valid_until.after_or_equal' => 'La date de validité doit être après ou égale à la date du document',
            'items.required' => 'Veuillez ajouter au moins un produit',
            'items.min' => 'Veuillez ajouter au moins un produit',
        ]);

        DB::beginTransaction();
        
        try {
            // Calculer les totaux
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['price'];
            }
            
            $taxRate = 0.1925; // 19.25%
            $taxAmount = $subtotal * $taxRate;
            $total = $subtotal + $taxAmount;
            
            // Créer le devis/proforma
            $quote = Quote::create([
                'document_type' => $validated['document_type'],
                'reference' => $validated['reference'],
                'customer_id' => $validated['customer_id'],
                'date' => $validated['date'],
                'valid_until' => $validated['valid_until'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            
            // Ajouter les lignes de produits
            foreach ($validated['items'] as $item) {
                $quote->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);
            }
            
            DB::commit();
            
            $documentName = $validated['document_type'] === 'proforma' ? 'Proforma' : 'Devis';
            
            return redirect()
                ->route('quotes.show', $quote)
                ->with('success', "{$documentName} créé avec succès !");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quote $quote)
    {
        $quote->load(['customer', 'items', 'creator']);
        
        return view('quotes.show', compact('quote'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quote $quote)
    {
        // Empêcher la modification si le document est converti en vente
        if ($quote->status === 'converted') {
            return back()->with('error', 'Impossible de modifier un document déjà converti en vente.');
        }
        
        $quote->load('items');
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        
        return view('quotes.edit', compact('quote', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quote $quote)
    {
        // Empêcher la modification si le document est converti
        if ($quote->status === 'converted') {
            return back()->with('error', 'Impossible de modifier un document déjà converti en vente.');
        }
        
        $validated = $request->validate([
            'document_type' => 'required|in:devis,proforma',
            'reference' => 'required|string|max:255|unique:quotes,reference,' . $quote->id,
            'customer_id' => 'required|exists:customers,id',
            'date' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        
        try {
            // Calculer les totaux
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['price'];
            }
            
            $taxRate = 0.1925;
            $taxAmount = $subtotal * $taxRate;
            $total = $subtotal + $taxAmount;
            
            // Mettre à jour le devis/proforma
            $quote->update([
                'document_type' => $validated['document_type'],
                'reference' => $validated['reference'],
                'customer_id' => $validated['customer_id'],
                'date' => $validated['date'],
                'valid_until' => $validated['valid_until'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
            ]);
            
            // Supprimer les anciennes lignes et recréer
            $quote->items()->delete();
            
            foreach ($validated['items'] as $item) {
                $quote->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);
            }
            
            DB::commit();
            
            $documentName = $validated['document_type'] === 'proforma' ? 'Proforma' : 'Devis';
            
            return redirect()
                ->route('quotes.show', $quote)
                ->with('success', "{$documentName} mis à jour avec succès !");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quote $quote)
    {
        // Empêcher la suppression si le document est converti
        if ($quote->status === 'converted') {
            return back()->with('error', 'Impossible de supprimer un document déjà converti en vente.');
        }
        
        try {
            $documentType = $quote->document_type === 'proforma' ? 'Proforma' : 'Devis';
            $reference = $quote->reference;
            
            $quote->delete();
            
            return redirect()
                ->route('quotes.index')
                ->with('success', "{$documentType} {$reference} supprimé avec succès !");
                
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Update the status of the quote/proforma
     */
    public function updateStatus(Request $request, Quote $quote)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,sent,accepted,rejected,expired',
        ]);
        
        $quote->update(['status' => $validated['status']]);
        
        $statusLabels = [
            'draft' => 'Brouillon',
            'sent' => 'Envoyé',
            'accepted' => 'Accepté',
            'rejected' => 'Rejeté',
            'expired' => 'Expiré',
        ];
        
        return back()->with('success', "Statut mis à jour : {$statusLabels[$validated['status']]}");
    }

    /**
     * Convert quote/proforma to sale
     */
    public function convertToSale(Quote $quote)
    {
        if ($quote->status === 'converted') {
            return back()->with('error', 'Ce document a déjà été converti en vente.');
        }
        
        DB::beginTransaction();
        
        try {
            // Créer la vente à partir du devis/proforma
            $sale = $quote->convertToSale();
            
            // Marquer le document comme converti
            $quote->update(['status' => 'converted']);
            
            DB::commit();
            
            $documentType = $quote->document_type === 'proforma' ? 'Proforma' : 'Devis';
            
            return redirect()
                ->route('sales.show', $sale)
                ->with('success', "{$documentType} converti en vente avec succès !");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Erreur lors de la conversion : ' . $e->getMessage());
        }
    }

    /**
     * Print/Download the quote/proforma as PDF
     */
    public function print(Quote $quote)
    {
        $quote->load(['customer', 'items', 'creator']);
        
        // Vous pouvez utiliser une bibliothèque comme DomPDF ou wkhtmltopdf
        return view('quotes.print', compact('quote'));
    }

    /**
     * Search products for autocomplete
     */
    public function searchProducts(Request $request)
    {
        $search = $request->get('q', '');
        
        $products = Product::where('name', 'like', "%{$search}%")
            ->where('stock', '>', 0)
            ->limit(10)
            ->get(['id', 'name', 'price', 'stock']);
        
        return response()->json($products);
    }
}