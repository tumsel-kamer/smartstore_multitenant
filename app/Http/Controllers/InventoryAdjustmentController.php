<?php

namespace App\Http\Controllers;

use App\Models\InventoryAdjustment;
use App\Models\InventoryAdjustmentItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryAdjustmentController extends Controller
{
    /**
     * Display a listing of inventory adjustments.
     */
    public function index(Request $request)
    {
        $query = InventoryAdjustment::with(['user', 'items.product']);
        
        // Recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }
        
        // Filtrage par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filtrage par type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }
        
        // Filtrage par date
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $adjustments = $query->paginate(15);
        
        return view('inventory-adjustments.index', compact('adjustments'));
    }

    /**
     * Get available adjustment types
     */
    private function getAdjustmentTypes()
    {
        return [
            'increase' => 'Augmentation',
            'decrease' => 'Diminution', 
            'correction' => 'Correction',
            'loss' => 'Perte',
            'damage' => 'Dommage',
            'theft' => 'Vol',
            'return' => 'Retour',
            'transfer' => 'Transfert'
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $adjustmentTypes = $this->getAdjustmentTypes();
        
        return view('inventory-adjustments.create', compact('adjustmentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Vérifier si des ajustements ont été ajoutés
        if (!$request->has('adjustments') || empty($request->adjustments) || !is_array($request->adjustments)) {
            return redirect()->back()
                ->withErrors(['adjustments' => 'Veuillez ajouter au moins un produit pour l\'ajustement.'])
                ->withInput();
        }

        // Validation des données
        $validated = $request->validate([
            'adjustments' => 'required|array|min:1',
            'adjustments.*.product_id' => 'required|exists:products,id',
            'adjustments.*.quantity_change' => 'required|integer|not_in:0',
            'adjustments.*.type' => 'required|in:increase,decrease,correction,loss,damage,theft,return,transfer',
            'adjustments.*.reason' => 'nullable|string|max:255'
        ], [
            'adjustments.required' => 'Veuillez ajouter au moins un produit pour l\'ajustement.',
            'adjustments.min' => 'Veuillez ajouter au moins un produit pour l\'ajustement.',
            'adjustments.*.product_id.required' => 'Le produit est requis.',
            'adjustments.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'adjustments.*.quantity_change.required' => 'La variation de quantité est requise.',
            'adjustments.*.quantity_change.integer' => 'La variation doit être un nombre entier.',
            'adjustments.*.quantity_change.not_in' => 'La variation ne peut pas être zéro.',
            'adjustments.*.type.required' => 'Le type d\'ajustement est requis.',
            'adjustments.*.type.in' => 'Type d\'ajustement invalide.',
            'adjustments.*.reason.max' => 'La raison ne peut pas dépasser 255 caractères.'
        ]);

        try {
            $processedCount = 0;

            // Traiter chaque ajustement
            foreach ($validated['adjustments'] as $adjustment) {
                // Créer l'enregistrement d'ajustement
                InventoryAdjustment::create([
                    'product_id' => $adjustment['product_id'],
                    'quantity_change' => $adjustment['quantity_change'],
                    'type' => $adjustment['type'],
                    'reason' => $adjustment['reason'] ?? null,
                    'user_id' => auth()->id(), // Si vous avez un système d'authentification
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Mettre à jour le stock du produit
                $product = Product::find($adjustment['product_id']);
                if ($product) {
                    $quantityChange = $adjustment['quantity_change'];
                    
                    // Si c'est une diminution ou perte, le changement est négatif
                    if (in_array($adjustment['type'], ['decrease', 'loss', 'damage', 'theft'])) {
                        $quantityChange = -abs($quantityChange);
                    } else {
                        $quantityChange = abs($quantityChange);
                    }
                    
                    $newQuantity = $product->quantity + $quantityChange;
                    
                    // S'assurer que la quantité ne devient pas négative
                    if ($newQuantity < 0) {
                        return redirect()->back()
                            ->withErrors(['error' => "La quantité du produit '{$product->name}' ne peut pas être négative."])
                            ->withInput();
                    }
                    
                    $product->update(['quantity' => $newQuantity]);
                    $processedCount++;
                }
            }

            return redirect()->route('products.index')
                ->with('success', "Ajustements de stock enregistrés avec succès. {$processedCount} produit(s) mis à jour.");
                
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'ajustement de stock: ' . $e->getMessage());
            
            return redirect()->back()
                ->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement des ajustements. Veuillez réessayer.'])
                ->withInput();
        }
    }

    /**
     * Display the specified inventory adjustment.
     */
    public function show(InventoryAdjustment $adjustment)
    {
        $adjustment->load(['user', 'items.product.category']);
        
        return view('inventory-adjustments.show', compact('adjustment'));
    }

    /**
     * Show the form for editing the specified inventory adjustment.
     */
    public function edit(InventoryAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Impossible de modifier un ajustement approuvé ou annulé.');
        }
        
        $adjustment->load(['items.product']);
        $products = Product::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        
        return view('inventory-adjustments.edit', compact('adjustment', 'products', 'categories'));
    }

    /**
     * Update the specified inventory adjustment.
     */
    public function update(Request $request, InventoryAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Impossible de modifier un ajustement approuvé ou annulé.');
        }
        
        $request->validate([
            'type' => 'required|in:increase,decrease,correction',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.old_quantity' => 'required|integer|min:0',
            'items.*.new_quantity' => 'required|integer|min:0',
            'items.*.reason' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        
        try {
            // Mettre à jour l'ajustement
            $adjustment->update([
                'type' => $request->type,
                'reason' => $request->reason,
                'notes' => $request->notes,
                'total_items' => count($request->items),
            ]);
            
            // Supprimer les anciens items
            $adjustment->items()->delete();
            
            // Créer les nouveaux items
            foreach ($request->items as $item) {
                InventoryAdjustmentItem::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id' => $item['product_id'],
                    'old_quantity' => $item['old_quantity'],
                    'new_quantity' => $item['new_quantity'],
                    'quantity_difference' => $item['new_quantity'] - $item['old_quantity'],
                    'reason' => $item['reason'] ?? '',
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('success', 'Ajustement d\'inventaire modifié avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    /**
     * Approve and apply the inventory adjustment.
     */
    public function processApproval(Request $request, InventoryAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Cet ajustement ne peut plus être approuvé.');
        }
        
        DB::beginTransaction();
        
        try {
            // Appliquer les ajustements aux stocks
            foreach ($adjustment->items as $item) {
                $product = $item->product;
                $product->update([
                    'stock_quantity' => $item->new_quantity
                ]);
            }
            
            // Marquer comme approuvé
            $adjustment->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
            
            DB::commit();
            
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('success', 'Ajustement approuvé et appliqué avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Erreur lors de l\'approbation : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified inventory adjustment.
     */
    public function destroy(InventoryAdjustment $adjustment)
    {
        if ($adjustment->status === 'approved') {
            return redirect()->route('inventory-adjustments.index')
                ->with('error', 'Impossible de supprimer un ajustement approuvé.');
        }
        
        $adjustment->delete();
        
        return redirect()->route('inventory-adjustments.index')
            ->with('success', 'Ajustement supprimé avec succès.');
    }

    /**
     * Search products for AJAX requests.
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('q', '');
        
        $products = Product::where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('sku', 'like', "%{$query}%");
        })
        ->select('id', 'name', 'sku', 'stock_quantity', 'price')
        ->orderBy('name')
        ->limit(10)
        ->get();
        
        return response()->json($products);
    }

    /**
     * Generate a unique reference for the adjustment.
     */
    private function generateReference()
    {
        $lastAdjustment = InventoryAdjustment::orderBy('id', 'desc')->first();
        $nextNumber = $lastAdjustment ? intval(substr($lastAdjustment->reference, 3)) + 1 : 1;
        
        return 'ADJ' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Show reports summary.
     */
    public function reportsSummary(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        
        $stats = [
            'total_adjustments' => InventoryAdjustment::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'pending_adjustments' => InventoryAdjustment::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('status', 'pending')->count(),
            'approved_adjustments' => InventoryAdjustment::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('status', 'approved')->count(),
            'total_items_adjusted' => InventoryAdjustmentItem::whereHas('adjustment', function($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('created_at', [$dateFrom, $dateTo]);
            })->count(),
        ];
        
        return view('inventory-adjustments.reports', compact('stats', 'dateFrom', 'dateTo'));
    }

    /**
     * Cancel an adjustment.
     */
    public function cancel(InventoryAdjustment $adjustment)
    {
        if (!$adjustment->canBeCancelled()) {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Cet ajustement ne peut plus être annulé.');
        }
        
        $adjustment->update([
            'status' => InventoryAdjustment::STATUS_CANCELLED,
        ]);
        
        return redirect()->route('inventory-adjustments.show', $adjustment)
            ->with('success', 'Ajustement annulé avec succès.');
    }

    /**
     * Get adjustment statistics for dashboard.
     */
    public function getStats(Request $request)
    {
        $period = $request->get('period', 'month'); // today, week, month, year
        
        $dateRange = match($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()]
        };
        
        $adjustments = InventoryAdjustment::dateRange($dateRange[0], $dateRange[1]);
        
        $stats = [
            'total' => $adjustments->count(),
            'pending' => $adjustments->pending()->count(),
            'approved' => $adjustments->approved()->count(),
            'cancelled' => $adjustments->cancelled()->count(),
            'increases' => $adjustments->byType(InventoryAdjustment::TYPE_INCREASE)->count(),
            'decreases' => $adjustments->byType(InventoryAdjustment::TYPE_DECREASE)->count(),
            'corrections' => $adjustments->byType(InventoryAdjustment::TYPE_CORRECTION)->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Bulk approve adjustments.
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'adjustments' => 'required|array|min:1',
            'adjustments.*' => 'exists:inventory_adjustments,id',
        ]);
        
        $adjustments = InventoryAdjustment::whereIn('id', $request->adjustments)
                                        ->pending()
                                        ->get();
        
        if ($adjustments->isEmpty()) {
            return back()->with('error', 'Aucun ajustement valide sélectionné.');
        }
        
        DB::beginTransaction();
        
        try {
            $approvedCount = 0;
            
            foreach ($adjustments as $adjustment) {
                // Appliquer les ajustements aux stocks
                foreach ($adjustment->items as $item) {
                    $product = $item->product;
                    $product->update([
                        'stock_quantity' => $item->new_quantity
                    ]);
                }
                
                // Marquer comme approuvé
                $adjustment->update([
                    'status' => InventoryAdjustment::STATUS_APPROVED,
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
                
                $approvedCount++;
            }
            
            DB::commit();
            
            return back()->with('success', "{$approvedCount} ajustements approuvés avec succès.");
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Erreur lors de l\'approbation groupée : ' . $e->getMessage());
        }
    }

    /**
     * Export adjustments to CSV.
     */
    public function export(Request $request)
    {
        $query = InventoryAdjustment::with(['user', 'items.product']);
        
        // Appliquer les filtres de la requête
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('type')) {
            $query->byType($request->type);
        }
        
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        }
        
        $adjustments = $query->get();
        
        $filename = 'ajustements_inventaire_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($adjustments) {
            $file = fopen('php://output', 'w');
            
            // Headers CSV
            fputcsv($file, [
                'Référence',
                'Type',
                'Raison',
                'Statut',
                'Créé par',
                'Date de création',
                'Approuvé par',
                'Date d\'approbation',
                'Nombre d\'items',
                'Différence totale',
            ]);
            
            foreach ($adjustments as $adjustment) {
                fputcsv($file, [
                    $adjustment->reference,
                    $adjustment->type_label,
                    $adjustment->reason,
                    $adjustment->status_label,
                    $adjustment->user->name ?? '',
                    $adjustment->created_at->format('d/m/Y H:i'),
                    $adjustment->approvedBy->name ?? '',
                    $adjustment->approved_at?->format('d/m/Y H:i') ?? '',
                    $adjustment->product_count,
                    $adjustment->total_quantity_difference,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}