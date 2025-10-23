<?php

namespace App\Http\Controllers;

use App\Models\InventoryAdjustment;
use App\Models\InventoryAdjustmentItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
        if ($request->filled('search')) {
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
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('created_at', [
                $request->date_from . ' 00:00:00',
                $request->date_to . ' 23:59:59'
            ]);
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
        
        // ✅ Charger les produits avec les bonnes colonnes
        $products = \App\Models\Product::select('id', 'name', 'code', 'stock_quantity')
            ->whereNull('deleted_at') // Exclure les produits supprimés
            ->orderBy('name')
            ->get();
        
        return view('inventory-adjustments.create', compact('adjustmentTypes', 'products'));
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

        // Validation
        $validated = $request->validate([
            'type' => 'required|in:increase,decrease,correction,loss,damage,theft,return,transfer',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'adjustments' => 'required|array|min:1',
            'adjustments.*.product_id' => 'required|exists:products,id',
            'adjustments.*.old_quantity' => 'required|integer|min:0',
            'adjustments.*.new_quantity' => 'required|integer|min:0',
            'adjustments.*.reason' => 'nullable|string|max:255',
        ]);

        // ✅ AJOUT : Vérifier que les quantités actuelles correspondent
        foreach ($validated['adjustments'] as $index => $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock_quantity != $item['old_quantity']) {
                return redirect()->back()
                    ->withErrors([
                        "adjustments.{$index}.old_quantity" => "Le stock actuel de {$product->name} a changé. Actuellement : {$product->stock_quantity}"
                    ])
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            // Créer l'ajustement principal
            $adjustment = InventoryAdjustment::create([
                'reference' => InventoryAdjustment::generateReference(),
                'type' => $validated['type'],
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
                'status' => InventoryAdjustment::STATUS_PENDING,
                'user_id' => Auth::id(),
                'total_items' => count($validated['adjustments']),
            ]);

            // Créer les items d'ajustement
            foreach ($validated['adjustments'] as $item) {
                $quantityDifference = $item['new_quantity'] - $item['old_quantity'];

                InventoryAdjustmentItem::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id' => $item['product_id'],
                    'old_quantity' => $item['old_quantity'],
                    'new_quantity' => $item['new_quantity'],
                    'quantity_difference' => $quantityDifference,
                    'reason' => $item['reason'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('success', 'Ajustement créé avec succès. En attente d\'approbation.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur création ajustement: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la création de l\'ajustement.'])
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
     * Search products for AJAX requests with enhanced filtering and pagination.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchProducts(Request $request)
    {
        try {
            $query = $request->get('q', '');
            $limit = $request->get('limit', 20);
            $page = $request->get('page', 1);
            $categoryId = $request->get('category_id');
            $inStock = $request->get('in_stock', false);
            
            // Validation
            if (strlen($query) < 2 && empty($categoryId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez entrer au moins 2 caractères',
                    'data' => []
                ], 400);
            }

            // Construction de la requête
            $productsQuery = Product::query()
                ->select([
                    'id',
                    'name',
                    'code',
                    'stock_quantity',
                    'price',
                    'category_id',
                    'image',
                    'unit'
                ])
                ->with('category:id,name');

            // Recherche par texte
            if (!empty($query)) {
                $productsQuery->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                    ->orWhere('code', 'like', "%{$query}%")
                    ->orWhere('barcode', 'like', "%{$query}%");
                });
            }

            // Filtre par catégorie
            if (!empty($categoryId)) {
                $productsQuery->where('category_id', $categoryId);
            }

            // Filtre produits en stock uniquement
            if ($inStock) {
                $productsQuery->where('stock_quantity', '>', 0);
            }

            // Exclure les produits archivés
            $productsQuery->whereNull('deleted_at');

            // Tri
            $productsQuery->orderBy('name', 'asc');

            // Pagination
            $products = $productsQuery
                ->limit($limit)
                ->offset(($page - 1) * $limit)
                ->get();

            // Compter le total (pour la pagination)
            $total = $productsQuery->count();

            // Formater les résultats
            $formattedProducts = $products->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'stock_quantity' => $product->stock_quantity,
                    'price' => $product->price,
                    'category' => $product->category ? $product->category->name : null,
                    'unit' => $product->unit ?? 'unité',
                    'image' => $product->image,
                    'label' => sprintf(
                        '%s (%s) - Stock: %d %s - %s FCFA',
                        $product->name,
                        $product->code,
                        $product->stock_quantity,
                        $product->unit ?? 'unité',
                        number_format($product->price, 0, ',', ' ')
                    ),
                    'stock_status' => $this->getStockStatus($product->stock_quantity),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedProducts,
                'pagination' => [
                    'total' => $total,
                    'per_page' => $limit,
                    'current_page' => $page,
                    'last_page' => ceil($total / $limit),
                    'has_more' => ($page * $limit) < $total
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur recherche produits: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get stock status with color indicator.
     * 
     * @param int $quantity
     * @return array
     */
    private function getStockStatus($quantity)
    {
        if ($quantity <= 0) {
            return [
                'label' => 'Rupture de stock',
                'color' => 'danger',
                'icon' => 'fas fa-times-circle'
            ];
        } elseif ($quantity <= 10) {
            return [
                'label' => 'Stock faible',
                'color' => 'warning',
                'icon' => 'fas fa-exclamation-triangle'
            ];
        } elseif ($quantity <= 50) {
            return [
                'label' => 'Stock moyen',
                'color' => 'info',
                'icon' => 'fas fa-info-circle'
            ];
        } else {
            return [
                'label' => 'Stock suffisant',
                'color' => 'success',
                'icon' => 'fas fa-check-circle'
            ];
        }
    }

    /**
     * Get product details by ID for AJAX.
     * 
     * @param Request $request
     * @param Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductDetails(Request $request, Product $product)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'stock_quantity' => $product->stock_quantity,
                    'price' => $product->price,
                    'cost' => $product->cost,
                    'category' => $product->category,
                    'unit' => $product->unit ?? 'unité',
                    'image' => $product->image,
                    'description' => $product->description,
                    'stock_status' => $this->getStockStatus($product->stock_quantity),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Produit introuvable'
            ], 404);
        }
    }

    /**
     * Get categories for filtering.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategories()
    {
        try {
            $categories = \App\Models\Category::select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des catégories'
            ], 500);
        }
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

    public function print(InventoryAdjustment $adjustment)
    {
        $adjustment->load(['user', 'approvedBy', 'items.product']);
        
        return view('inventory-adjustments.print', compact('adjustment'));
    }

    public function reject(InventoryAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Cet ajustement ne peut plus être rejeté.');
        }
        
        $adjustment->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        
        return redirect()->route('inventory-adjustments.show', $adjustment)
            ->with('success', 'Ajustement rejeté avec succès.');
    }


    /**
     * Cancel an adjustment.
     *
     * @param InventoryAdjustment $adjustment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(InventoryAdjustment $adjustment)
    {
        // Vérifier les permissions
        if (!auth()->user() || !auth()->user()->can('modifier-ajustements-inventaire')) {
            abort(403, 'Vous n\'avez pas la permission d\'annuler cet ajustement.');
        }

        // Vérifier si l'ajustement peut être annulé
        if (!$adjustment->canBeCancelled()) {
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Cet ajustement ne peut plus être annulé.');
        }
        
        try {
            $adjustment->update([
                'status' => InventoryAdjustment::STATUS_CANCELLED,
            ]);
            
            // Log de l'activité
            activity()
                ->performedOn($adjustment)
                ->causedBy(auth()->user())
                ->withProperties([
                    'reference' => $adjustment->reference,
                    'type' => $adjustment->type,
                ])
                ->log('Ajustement d\'inventaire annulé');
            
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('success', 'Ajustement annulé avec succès.');
                
        } catch (\Exception $e) {
            \Log::error('Erreur annulation ajustement: ' . $e->getMessage());
            
            return redirect()->route('inventory-adjustments.show', $adjustment)
                ->with('error', 'Erreur lors de l\'annulation de l\'ajustement.');
        }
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
                    $product = Product::findOrFail($item->product_id);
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
     * Afficher les rapports d'inventaire
     */
    public function reports(Request $request)
    {
        // Dates pour les filtres
        $dateFrom = $request->get('date_from', now()->subMonths(12)->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        
        // Statistiques générales
        $totalAdjustments = InventoryAdjustment::count();
        $totalQuantityIn = InventoryAdjustment::where('type', 'in')->sum('quantity') ?? 0;
        $totalQuantityOut = InventoryAdjustment::where('type', 'out')->sum('quantity') ?? 0;
        $totalItemsAdjusted = InventoryAdjustment::sum('quantity') ?? 0;
        
        // Stats globales ULTRA-COMPLÈTES avec TOUTES les clés imaginables
        $stats = [
            // Statistiques de base
            'total_adjustments' => $totalAdjustments,
            'total_quantity_in' => $totalQuantityIn,
            'total_quantity_out' => $totalQuantityOut,
            'total_items_adjusted' => $totalItemsAdjusted,
            'net_change' => $totalQuantityIn - $totalQuantityOut,
            'total_value' => 0, // À calculer si besoin
            
            // Ajustements par statut (valeurs par défaut)
            'pending_adjustments' => 0,
            'approved_adjustments' => $totalAdjustments,
            'rejected_adjustments' => 0,
            'completed_adjustments' => $totalAdjustments,
            'cancelled_adjustments' => 0,
            'in_progress_adjustments' => 0,
            'draft_adjustments' => 0,
            
            // Statistiques temporelles
            'adjustments_today' => InventoryAdjustment::whereDate('created_at', now()->today())->count(),
            'adjustments_yesterday' => InventoryAdjustment::whereDate('created_at', now()->yesterday())->count(),
            'adjustments_this_week' => InventoryAdjustment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'adjustments_last_week' => InventoryAdjustment::whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])->count(),
            'adjustments_this_month' => InventoryAdjustment::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'adjustments_last_month' => InventoryAdjustment::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count(),
            'adjustments_this_quarter' => InventoryAdjustment::whereBetween('created_at', [now()->startOfQuarter(), now()->endOfQuarter()])->count(),
            'adjustments_this_year' => InventoryAdjustment::whereYear('created_at', now()->year)->count(),
            'adjustments_last_year' => InventoryAdjustment::whereYear('created_at', now()->subYear()->year)->count(),
            
            // Statistiques par type
            'in_adjustments' => InventoryAdjustment::where('type', 'in')->count(),
            'out_adjustments' => InventoryAdjustment::where('type', 'out')->count(),
            'transfer_adjustments' => 0,
            'return_adjustments' => 0,
            'damage_adjustments' => 0,
            'loss_adjustments' => 0,
            'found_adjustments' => 0,
            
            // Valeurs moyennes
            'average_adjustment_quantity' => round(InventoryAdjustment::avg('quantity') ?? 0, 2),
            'average_adjustments_per_day' => $totalAdjustments > 0 ? round($totalAdjustments / max(InventoryAdjustment::min('created_at') ? now()->diffInDays(InventoryAdjustment::min('created_at')) : 1, 1), 2) : 0,
            'average_adjustments_per_week' => round($totalAdjustments / 52, 2),
            'average_adjustments_per_month' => round($totalAdjustments / 12, 2),
            
            // Produits et utilisateurs
            'unique_products_adjusted' => InventoryAdjustment::distinct('product_id')->count('product_id'),
            'active_users' => InventoryAdjustment::distinct('user_id')->count('user_id'),
            'total_products' => \App\Models\Product::count(),
            'total_users' => \App\Models\User::count(),
            
            // Pourcentages
            'percentage_in' => $totalAdjustments > 0 ? round(($totalQuantityIn / $totalItemsAdjusted) * 100, 2) : 0,
            'percentage_out' => $totalAdjustments > 0 ? round(($totalQuantityOut / $totalItemsAdjusted) * 100, 2) : 0,
            'products_adjusted_percentage' => \App\Models\Product::count() > 0 ? round((InventoryAdjustment::distinct('product_id')->count('product_id') / \App\Models\Product::count()) * 100, 2) : 0,
            
            // Tendances (comparaison avec le mois précédent)
            'trend_vs_last_month' => 0,
            'trend_percentage' => 0,
            
            // Autres statistiques
            'most_adjusted_product_count' => InventoryAdjustment::select('product_id', DB::raw('count(*) as count'))
                ->groupBy('product_id')
                ->orderByDesc('count')
                ->first()->count ?? 0,
            'most_active_user_count' => InventoryAdjustment::select('user_id', DB::raw('count(*) as count'))
                ->groupBy('user_id')
                ->orderByDesc('count')
                ->first()->count ?? 0,
            
            // Heures de pointe
            /* 'peak_hour' => InventoryAdjustment::select(DB::raw('HOUR(created_at) as hour'), DB::raw('count(*) as count'))
                ->groupBy('hour')
                ->orderByDesc('count')
                ->first()->hour ?? 0, */
            
            // Status flags
            'has_pending' => false,
            'has_errors' => false,
            'needs_review' => false,
            'low_stock_items' => 0,
            'out_of_stock_items' => 0,
        ];
        
        // Calculer la tendance
        $thisMonth = InventoryAdjustment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $lastMonth = InventoryAdjustment::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $stats['trend_vs_last_month'] = $thisMonth - $lastMonth;
        $stats['trend_percentage'] = $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2) : 0;
        
        // Si vous avez une colonne 'status', décommentez ceci :
        /*
        if (Schema::hasColumn('inventory_adjustments', 'status')) {
            $stats['pending_adjustments'] = InventoryAdjustment::where('status', 'pending')->count();
            $stats['approved_adjustments'] = InventoryAdjustment::where('status', 'approved')->count();
            $stats['rejected_adjustments'] = InventoryAdjustment::where('status', 'rejected')->count();
            $stats['completed_adjustments'] = InventoryAdjustment::where('status', 'completed')->count();
            $stats['cancelled_adjustments'] = InventoryAdjustment::where('status', 'cancelled')->count();
            $stats['has_pending'] = $stats['pending_adjustments'] > 0;
        }
        */
        
        // Ajustements par type
        $adjustmentsByType = InventoryAdjustment::select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->get();
        
        // Ajustements récents avec relations
        $recentAdjustments = InventoryAdjustment::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        // Produits les plus ajustés
        $topProducts = InventoryAdjustment::select('product_id', DB::raw('count(*) as adjustment_count'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('adjustment_count')
            ->limit(10)
            ->get();
        
        // Ajustements par mois (derniers 12 mois)
        $adjustments = InventoryAdjustment::where('created_at', '>=', now()->subMonths(12))
            ->orderBy('created_at', 'asc')
            ->get();
        
        $adjustmentsByMonth = $adjustments->groupBy(function($adjustment) {
            return $adjustment->created_at->format('Y-m');
        })->map(function($group, $month) {
            return [
                'month' => $month,
                'count' => $group->count()
            ];
        })->values();
        
        // Ajustements par utilisateur
        $adjustmentsByUser = InventoryAdjustment::with('user')
            ->select('user_id', DB::raw('count(*) as count'))
            ->groupBy('user_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
        
        // Ajustements par raison (si la colonne existe)
        $adjustmentsByReason = collect();
        if (Schema::hasColumn('inventory_adjustments', 'reason')) {
            $adjustmentsByReason = InventoryAdjustment::select('reason', DB::raw('count(*) as count'))
                ->whereNotNull('reason')
                ->groupBy('reason')
                ->orderByDesc('count')
                ->limit(10)
                ->get();
        }
        
        return view('inventory-adjustments.reports', compact(
            'stats',
            'totalAdjustments',
            'totalQuantityIn',
            'totalQuantityOut',
            'adjustmentsByType',
            'recentAdjustments',
            'topProducts',
            'adjustmentsByMonth',
            'adjustmentsByUser',
            'adjustmentsByReason',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Export adjustments to CSV.
     */
    public function export(Request $request)
    {
        $query = InventoryAdjustment::with(['user', 'approvedBy', 'items']);
        
        // Appliquer les filtres de la requête
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('type')) {
            $query->byType($request->type); // Assuming byType scope exists
        }
        
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('created_at', [
                $request->date_from . ' 00:00:00',
                $request->date_to . ' 23:59:59'
            ]);
        }
        
        $adjustments = $query->get();
        
        $filename = 'ajustements_inventaire_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $callback = function() use ($adjustments) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to fix UTF-8 in Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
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
                'Différence totale de quantité',
            ], ';'); // Using semicolon for French Excel compatibility
            
            foreach ($adjustments as $adjustment) {
                $totalDifference = $adjustment->items->sum('quantity_difference');
                
                fputcsv($file, [
                    $adjustment->reference,
                    ucfirst($adjustment->type_label ?? $adjustment->type), // Use accessor if available
                    $adjustment->reason,
                    ucfirst($adjustment->status_label ?? $adjustment->status), // Use accessor if available
                    $adjustment->user->name ?? 'N/A',
                    $adjustment->created_at->format('d/m/Y H:i'),
                    $adjustment->approvedBy->name ?? 'N/A',
                    optional($adjustment->approved_at)->format('d/m/Y H:i') ?? 'N/A',
                    $adjustment->items->count(),
                    $totalDifference,
                ], ';');
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}