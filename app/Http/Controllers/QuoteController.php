<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Category;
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
        
        // Filtrer par type de document (devis ou proforma)
        $documentType = $request->get('document_type', 'devis');
        if (in_array($documentType, ['devis', 'proforma'])) {
            $query->where('document_type', $documentType);
        }
        
        // Filtrer par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filtrer par client
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        
        // Filtrer par plage de dates
        if ($request->filled('date_from')) {
            $query->whereDate('quote_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('quote_date', '<=', $request->date_to);
        }
        
        // Recherche par référence ou nom du client
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                ->orWhereHas('customer', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            });
        }
        
        $quotes = $query->paginate(20)->withQueryString();
        
        // Définir les statuts disponibles
        $statuses = [
            'draft' => 'Brouillon',
            'sent' => 'Envoyé',
            'accepted' => 'Accepté',
            'rejected' => 'Rejeté',
            'expired' => 'Expiré',
            'converted' => 'Converti',
        ];
        
        // Récupérer les clients pour le filtre
        $customers = Customer::select('id', 'name')
            ->orderBy('name')
            ->get();
        
        return view('quotes.index', compact('quotes', 'statuses', 'customers'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('quantity', '>', 0)
            ->select('id', 'name', 'code', 'selling_price', 'quantity')
            ->orderBy('name')
            ->get();
        
        // Récupérer les catégories pour la création rapide de produits
        $categories = Category::active()->orderBy('name')->get();
        
        // Déterminer le type de document à créer
        $documentType = $request->get('type', 'devis');
        
        return view('quotes.create', compact('customers', 'products', 'categories', 'documentType'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Quote $quote)
    {
        $quote->load(['customer', 'items', 'user']);
        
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
        $products = Product::where('quantity', '>', 0)
            ->select('id', 'name', 'code', 'selling_price', 'quantity')
            ->orderBy('name')
            ->get();
        
        return view('quotes.edit', compact('quote', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quote $quote)
    {
        if ($quote->status === Quote::STATUS_CONVERTED) {
            return back()->with('error', 'Impossible de modifier un document converti.');
        }
        
        $validated = $request->validate([
            'document_type' => 'required|in:devis,proforma',
            'reference' => 'required|string|max:255|unique:quotes,reference,' . $quote->id,
            'customer_id' => 'required|exists:customers,id',
            'quote_date' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:quote_date',
            'apply_tax' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        
        try {
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }
            
            $applyTax = $validated['apply_tax'] ?? true;
            $totals = $quote->calculateTotals($subtotal, $applyTax);

            $quote->update([
                'document_type' => $validated['document_type'],
                'reference' => $validated['reference'],
                'customer_id' => $validated['customer_id'],
                'quote_date' => $validated['quote_date'],
                'valid_until' => $validated['valid_until'],
                'subtotal' => $totals['subtotal'],
                'apply_tax' => $applyTax,
                'tax_amount' => $totals['tax_amount'],
                'total_amount' => $totals['total_amount'],
                'notes' => $validated['notes'] ?? null,
            ]);
            
            $quote->items()->delete();
            
            foreach ($validated['items'] as $item) {
                $itemTotal = $item['quantity'] * $item['unit_price'];
                $quote->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $itemTotal,
                ]);
            }
            
            DB::commit();
            
            $documentName = $validated['document_type'] === 'proforma' ? 'Proforma' : 'Devis';
            return redirect()
                ->route('quotes.show', $quote)
                ->with('success', "{$documentName} mis à jour !");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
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
        $quote->load(['customer', 'items', 'user']);
        
        return view('quotes.print', compact('quote'));
    }

    /**
     * Search products for autocomplete (API)
     */
    public function searchProducts(Request $request)
    {
        $search = $request->get('q', '');
        
        $products = Product::where('quantity', '>', 0)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->select('id', 'name', 'code', 'selling_price', 'quantity')
            ->limit(15)
            ->get();
        
        return response()->json($products);
    }
}