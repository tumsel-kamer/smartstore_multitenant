<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Enums\SaleStatus;
use App\Models\SaleReturn;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\StoreSaleReturnRequest;
use Carbon\Carbon;

use App\Enums\SaleReturnStatus;
class SaleReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-retours-ventes')->only(['index', 'pending', 'show', 'reports', 'getSaleDetails', 'getReturnStatistics', 'searchSales']);
        $this->middleware('can:creer-retours-ventes')->only(['create', 'store']);
        $this->middleware('can:modifier-retours-ventes')->only(['updateStatus', 'bulkUpdate']);
        $this->middleware('can:supprimer-retours-ventes')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = SaleReturn::with(['sale.customer', 'product', 'processedBy', 'saleItem']);
        $this->applyFilters($query, $request);
        $returns = $query->orderBy('created_at', 'desc')->paginate(20);
        $stats = $this->getStats();

        return view('sales.returns.index', compact('returns', 'stats'));
    }

    public function pending(Request $request)
    {
        $query = SaleReturn::with(['sale.customer', 'product', 'processedBy', 'saleItem'])
                        ->pending();

        $this->applyFilters($query, $request);
        
        // Clone the query to get stats for all filtered pending returns before pagination.
        $statsQuery = clone $query;
        
        // More efficient way to calculate stats using a single DB query
        $stats = $statsQuery->selectRaw("
            SUM(quantity_returned) as total_quantity,
            SUM(refund_amount) as estimated_value,
            MIN(created_at) as oldest_return_date
        ")->first();

        $totalQuantity = $stats->total_quantity ?? 0;
        $estimatedValue = $stats->estimated_value ?? 0;
        $oldestDays = $stats->oldest_return_date ? Carbon::parse($stats->oldest_return_date)->diffInDays(now()) : 0;

        // Paginate the results and append query string to pagination links.
        $pendingReturns = $query->orderBy('created_at', 'asc')->paginate(
            $request->input('per_page', 20)
        )->withQueryString();

        return view('sales.returns.pending', compact(
            'pendingReturns',
            'totalQuantity',
            'estimatedValue',
            'oldestDays',
        ));
    }

    // Ajoutez ces méthodes dans votre SaleReturnController existant

    /**
     * Recherche des ventes pour les retours
     */
    public function searchSales(Request $request)
    {
        try {
            $query = Sale::with(['customer', 'items.product'])
                ->where('status', 'completed') // Seulement les ventes complétées
                ->orderBy('created_at', 'desc');

            // Recherche par ID de vente
            if ($request->filled('sale_id')) {
                $query->where('id', $request->sale_id);
            }

            // Recherche par date
            if ($request->filled('sale_date')) {
                $query->whereDate('created_at', $request->sale_date);
            }

            // Recherche par terme (client, produit, SKU)
            if ($request->filled('search_term')) {
                $searchTerm = '%' . $request->search_term . '%';
                $query->where(function($q) use ($searchTerm) {
                    $q->whereHas('customer', function($customerQuery) use ($searchTerm) {
                        $customerQuery->where('name', 'like', $searchTerm);
                    })
                    ->orWhereHas('items.product', function($productQuery) use ($searchTerm) {
                        $productQuery->where('name', 'like', $searchTerm)
                                    ->orWhere('sku', 'like', $searchTerm);
                    });
                });
            }

            $sales = $query->limit(20)->get();

            return response()->json([
                'success' => true,
                'sales' => $sales->map(function($sale) {
                    return [
                        'id' => $sale->id,
                        'reference' => $sale->reference,
                        'total_amount' => $sale->total_amount,
                        'created_at' => $sale->created_at,
                        'customer_name' => $sale->customer->name ?? 'Client anonyme',
                        'items_count' => $sale->items->count(),
                        'can_be_returned' => $sale->canBeReturned(),
                    ];
                })
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur recherche ventes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche des ventes'
            ], 500);
        }
    }

    public function create(Request $request)
    {
        $sale = null;
        $returns = collect(); // Always initialize as empty collection
        
        if ($request->filled('sale_id')) {
            try {
                $sale = Sale::with(['items.product', 'returns.product'])->findOrFail($request->sale_id);
                $returns = $sale->returns; // This will be a collection
            } catch (\Exception $e) {
                return back()->withErrors(['sale_id' => 'Vente introuvable avec l\'ID fourni.']);
            }
        }

        return view('sales.returns.create', compact('sale', 'returns'));
    }

    public function store(Request $request)
    {
        // Validation personnalisée
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'returns' => 'required|array|min:1',
            'returns.*.sale_item_id' => 'required|exists:sale_items,id',
            'returns.*.quantity_returned' => 'required|integer|min:1',
            'returns.*.reason' => 'required|string|max:255',
        ], [
            'returns.required' => 'Aucun retour n\'a été spécifié.',
            'returns.min' => 'Au moins un retour doit être spécifié.',
            'returns.*.quantity_returned.required' => 'La quantité retournée est requise.',
            'returns.*.quantity_returned.min' => 'La quantité retournée doit être d\'au moins 1.',
            'returns.*.reason.required' => 'La raison du retour est requise.',
        ]);

        $sale = Sale::findOrFail($request->sale_id);

        // Vérification du statut de la vente
        if (isset($sale->status) && $sale->status === 'cancelled') {
            return back()->withErrors(['error' => 'Impossible de retourner des articles pour une vente annulée.']);
        }

        // Filtrer seulement les retours avec une quantité > 0
        $returnItemsData = collect($request->returns)->filter(function ($return) {
            return isset($return['quantity_returned']) && $return['quantity_returned'] > 0;
        });

        if ($returnItemsData->isEmpty()) {
            return back()->withErrors(['error' => 'Aucune quantité valide spécifiée pour les retours.']);
        }

        $saleItemIds = $returnItemsData->pluck('sale_item_id');

        // Charger les articles de la vente avec leurs produits
        $saleItems = SaleItem::with('product')
            ->whereIn('id', $saleItemIds)
            ->where('sale_id', $sale->id)
            ->get()
            ->keyBy('id');

        // Calculer les retours existants
        $existingReturns = SaleReturn::whereIn('sale_item_id', $saleItemIds)
            ->where('status', '!=', SaleReturnStatus::REJECTED) // Ne pas compter les retours rejetés
            ->select('sale_item_id', DB::raw('SUM(quantity_returned) as total_returned'))
            ->groupBy('sale_item_id')
            ->get()
            ->keyBy('sale_item_id');

        DB::beginTransaction();
        try {
            $totalRefundAmount = 0;
            $processedReturns = [];

            foreach ($returnItemsData as $returnData) {
                $saleItem = $saleItems->get($returnData['sale_item_id']);

                if (!$saleItem) {
                    throw new \Exception("Article de vente invalide fourni.");
                }
                
                $alreadyReturned = $existingReturns->get($saleItem->id)->total_returned ?? 0;
                $quantityToReturn = (int) $returnData['quantity_returned'];
                
                // Vérification de la quantité disponible
                if (($alreadyReturned + $quantityToReturn) > $saleItem->quantity) {
                    $available = $saleItem->quantity - $alreadyReturned;
                    throw new \Exception("Quantité de retour trop élevée pour {$saleItem->product->name}. Quantité disponible pour retour : {$available}");
                }

                $refundAmount = $saleItem->unit_price * $quantityToReturn;
                $totalRefundAmount += $refundAmount;

                // Créer le retour
                $saleReturn = SaleReturn::create([
                    'sale_id' => $sale->id,
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $saleItem->product_id,
                    'processed_by_user_id' => Auth::id(),
                    'quantity_returned' => $quantityToReturn,
                    'refund_amount' => $refundAmount,
                    'reason' => $returnData['reason'],
                    'status' => SaleReturnStatus::PENDING // Change status to pending for review
                ]);

                // Stock is no longer incremented here. It will be handled in updateStatus.
                // $saleItem->product->increment('quantity', $quantityToReturn);

                 $processedReturns[] = [
                    'product' => $saleItem->product->name,
                    'quantity' => $quantityToReturn,
                    'amount' => $refundAmount
                ];

                Log::info("Retour traité", [
                    'sale_id' => $sale->id,
                    'product_id' => $saleItem->product_id,
                    'quantity' => $quantityToReturn,
                    'refund_amount' => $refundAmount,
                    'user_id' => Auth::id()
                ]);
            }

            DB::commit();

            $message = "Demande de retour enregistrée pour " . count($processedReturns) . " article(s). Elle est en attente de traitement.";

            return redirect()->route('sales.returns.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors du traitement des retours", [
                'error' => $e->getMessage(),
                'sale_id' => $sale->id,
                'user_id' => Auth::id()
            ]);
            
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit(SaleReturn $return)
    {
        $return->load(['sale.items.product', 'product', 'saleItem']);
        
        // Vérifier si le retour peut être modifié (seulement les retours en attente)
        if ($return->status !== SaleReturnStatus::PENDING) {
            return redirect()->route('sales.returns.show', $return)
                ->with('error', 'Seuls les retours en attente peuvent être modifiés.');
        }

        return view('sales.returns.edit', compact('return'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SaleReturn $return)
    {
        // Vérifier si le retour peut être modifié
        if ($return->status !== SaleReturnStatus::PENDING) {
            return back()->withErrors(['error' => 'Seuls les retours en attente peuvent être modifiés.']);
        }

        $request->validate([
            'quantity_returned' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $oldQuantity = $return->quantity_returned;
            $newQuantity = (int) $request->quantity_returned;

            // Vérifier la quantité disponible
            $existingReturns = SaleReturn::where('sale_item_id', $return->sale_item_id)
                ->where('status', '!=', SaleReturnStatus::REJECTED)
                ->where('id', '!=', $return->id) // Exclure le retour actuel
                ->select(DB::raw('SUM(quantity_returned) as total_returned'))
                ->first();

            $alreadyReturned = $existingReturns->total_returned ?? 0;
            $saleItem = $return->saleItem;

            if (($alreadyReturned + $newQuantity) > $saleItem->quantity) {
                $available = $saleItem->quantity - $alreadyReturned;
                throw new \Exception("Quantité de retour trop élevée. Quantité disponible pour retour : {$available}");
            }

            // Calculer le nouveau montant de remboursement
            $refundAmount = $saleItem->unit_price * $newQuantity;

            // Mettre à jour le retour
            $return->update([
                'quantity_returned' => $newQuantity,
                'refund_amount' => $refundAmount,
                'reason' => $request->reason,
            ]);

            DB::commit();

            Log::info("Retour modifié", [
                'return_id' => $return->id,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('sales.returns.show', $return)
                ->with('success', 'Retour modifié avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la modification du retour", [
                'error' => $e->getMessage(),
                'return_id' => $return->id,
                'user_id' => Auth::id()
            ]);
            
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SaleReturn $return)
    {
        DB::beginTransaction();
        try {
            // Vérifier si le retour peut être supprimé (seulement les retours en attente)
            if ($return->status !== SaleReturnStatus::PENDING) {
                return back()->withErrors(['error' => 'Seuls les retours en attente peuvent être supprimés.']);
            }

            $returnId = $return->id;
            $saleId = $return->sale_id;
            $productName = $return->product->name;

            // Supprimer le retour
            $return->delete();

            DB::commit();

            Log::info("Retour supprimé", [
                'return_id' => $returnId,
                'sale_id' => $saleId,
                'product_name' => $productName,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('sales.returns.index')
                ->with('success', 'Retour supprimé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la suppression du retour", [
                'error' => $e->getMessage(),
                'return_id' => $return->id,
                'user_id' => Auth::id()
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors de la suppression du retour.']);
        }
    }

    public function show(SaleReturn $return)
    {
        $return->load([
            'sale.items.product', 
            'product', 
            'saleItem', 
            'processedBy'
        ]);
        
        return view('sales.returns.show', compact('return'));
    }

    public function updateStatus(Request $request, SaleReturn $return)
    {
        $validated = $request->validate([
            'status' => ['required', new \Illuminate\Validation\Rules\Enum(SaleReturnStatus::class)]
        ]);

        $oldStatus = $return->status;
        $newStatusEnum = SaleReturnStatus::from($validated['status']);

        DB::beginTransaction();
        try {
            $updateData = ['status' => $newStatusEnum];

            // Only process if status is actually changing
            if ($oldStatus !== $newStatusEnum) {
                // Case 1: Approving a pending or rejected return -> increment stock
                if ($newStatusEnum === SaleReturnStatus::COMPLETED && $oldStatus !== SaleReturnStatus::COMPLETED) {
                    $return->product?->increment('quantity', $return->quantity_returned);
                }
                // Case 2: Rejecting a previously completed return -> decrement stock
                elseif ($newStatusEnum === SaleReturnStatus::REJECTED && $oldStatus === SaleReturnStatus::COMPLETED) {
                    $return->product?->decrement('quantity', $return->quantity_returned);
                }

                // Set processed timestamp and user if moving out of 'pending'
                if ($oldStatus === SaleReturnStatus::PENDING) {
                    $updateData['processed_by_user_id'] = Auth::id();
                    $updateData['processed_at'] = now();
                }

                $return->update($updateData);
            }

            DB::commit();

            Log::info("Statut de retour mis à jour", [
                'return_id' => $return->id,
                'old_status' => $oldStatus->value,
                'new_status' => $newStatusEnum->value,
                'user_id' => auth()->id()
            ]);

            return redirect()->back()->with('success', 'Statut mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la mise à jour du statut", [
                'error' => $e->getMessage(),
                'return_id' => $return->id
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour du statut.']);
        }
    }

    /**
     * Process bulk actions on sale returns.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,export,delete', // Added delete action
            'selected_returns' => 'required|string',
        ]);

        $returnIds = explode(',', $validated['selected_returns']);
        if (empty($returnIds) || (count($returnIds) === 1 && empty($returnIds[0]))) {
            return back()->with('error', 'No returns selected.');
        }

        // We only want to process pending returns for status updates
        $query = SaleReturn::with(['product', 'sale.customer'])->whereIn('id', $returnIds);
        if (!in_array($validated['action'], ['export', 'delete'])) { // Only filter by pending for approve/reject
            $query->pending();
        }
        $returns = $query->get();

        if ($returns->isEmpty()) {
            return back()->with('warning', 'No processable returns found for the selected IDs. They might have been handled already.');
        }

        $action = $validated['action'];

        if ($action === 'export') {
            $fileName = 'returns-export-' . now()->format('Y-m-d-His') . '.csv';
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $columns = ['ID', 'Sale ID', 'Customer', 'Product Name', 'Product Code', 'Qty Returned', 'Reason', 'Status', 'Return Date'];

            $callback = function() use($returns, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                foreach ($returns as $return) {
                    fputcsv($file, [
                        $return->id,
                        $return->sale_id,
                        $return->sale->customer->name ?? 'N/A',
                        $return->product->name ?? 'Product Deleted',
                        $return->product->code ?? 'N/A',
                        $return->quantity_returned,
                        $return->reason,
                        $return->status,
                        $return->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        DB::beginTransaction();
        try {
            foreach ($returns as $return) {
                if ($action === 'approve') {
                    if ($return->status === SaleReturnStatus::PENDING) { // Only approve pending returns
                        $return->product?->increment('quantity', $return->quantity_returned);
                        $return->status = SaleReturnStatus::COMPLETED;
                        $return->processed_by_user_id = Auth::id();
                        $return->processed_at = now();
                        $return->save();
                    }
                } elseif ($action === 'reject') {
                    if ($return->status === SaleReturnStatus::PENDING) { // Only reject pending returns
                        $return->status = SaleReturnStatus::REJECTED;
                        $return->processed_by_user_id = Auth::id();
                        $return->processed_at = now();
                        $return->save();
                    }
                } elseif ($action === 'delete') {
                    $return->delete(); // Permanently delete the return
                }
            }
            DB::commit();
            return redirect()->route('sales.returns.pending')->with('success', count($returns) . " returns have been " . ($action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'deleted')) . ".");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk return update failed', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return back()->with('error', 'An error occurred while processing the bulk action.');
        }
    }

    /**
     * Détails d'une vente pour création de retour
     */
    public function getSaleDetails($saleId)
    {
        try {
            $sale = Sale::with(['items.product', 'returns'])
                ->where('status', 'completed')
                ->findOrFail($saleId);

            // Calculer les quantités déjà retournées
            $existingReturns = SaleReturn::where('sale_id', $sale->id)
                ->where('status', '!=', SaleReturnStatus::REJECTED)
                ->select('sale_item_id', DB::raw('SUM(quantity_returned) as total_returned'))
                ->groupBy('sale_item_id')
                ->get()
                ->keyBy('sale_item_id');

            $items = $sale->items->map(function ($item) use ($existingReturns) {
                $alreadyReturned = $existingReturns->get($item->id)->total_returned ?? 0;
                
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku ?? '',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'already_returned' => $alreadyReturned,
                    'available_for_return' => max(0, $item->quantity - $alreadyReturned)
                ];
            });

            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'reference' => $sale->reference,
                    'total_amount' => $sale->total_amount,
                    'created_at' => $sale->created_at,
                    'customer_name' => $sale->customer->name ?? 'Client anonyme',
                    'can_be_returned' => $sale->canBeReturned()
                ],
                'items' => $items
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Vente introuvable ou erreur lors du chargement'
            ], 404);
        }
    }

    public function getReturnStatistics()
    {
        return response()->json($this->getStats(true));
    }

    public function reports(Request $request)
    {
        // 1. Validate and prepare date range
        $validated = $request->validate([
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date'] ?? now()->subDays(29))->startOfDay();
        $endDate = Carbon::parse($validated['end_date'] ?? now())->endOfDay();

        // 2. Fetch all data using private helper methods
        $stats = $this->getGeneralReportStats($startDate, $endDate);
        $dailyReturns = $this->getDailyReturnsChartData($startDate, $endDate);
        $topReturnedProducts = $this->getTopReturnedProducts($startDate, $endDate);
        $returnReasons = $this->getReturnReasonsAnalysis($startDate, $endDate);

        return view('sales.returns.reports', compact(
            'stats',
            'dailyReturns',
            'topReturnedProducts',
            'returnReasons',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Export the returns report to a PDF file.
     */
    public function exportPdf(Request $request)
    {
        // 1. Validate and prepare date range (same as reports method)
        $validated = $request->validate([
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date'] ?? now()->subDays(29))->startOfDay();
        $endDate = Carbon::parse($validated['end_date'] ?? now())->endOfDay();

        // 2. Fetch all data using the same private helper methods
        $data = [
            'stats' => $this->getGeneralReportStats($startDate, $endDate),
            'topReturnedProducts' => $this->getTopReturnedProducts($startDate, $endDate),
            'returnReasons' => $this->getReturnReasonsAnalysis($startDate, $endDate),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];

        // 3. Generate PDF
        try {
            $pdf = Pdf::loadView('sales.returns.reports-pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->stream('rapport-retours-' . now()->format('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération du PDF des retours: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la génération du PDF.');
        }
    }

    /**
     * Get general statistics for the report in a single, efficient query.
     */
    private function getGeneralReportStats(Carbon $startDate, Carbon $endDate): array
    {
        $stats = SaleReturn::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("
                COUNT(*) as total_returns,
                SUM(CASE WHEN status = '" . SaleReturnStatus::PENDING->value . "' THEN 1 ELSE 0 END) as pending_returns,
                SUM(CASE WHEN status = '" . SaleReturnStatus::COMPLETED->value . "' THEN 1 ELSE 0 END) as completed_returns,
                SUM(CASE WHEN status = '" . SaleReturnStatus::REJECTED->value . "' THEN 1 ELSE 0 END) as rejected_returns,
                SUM(CASE WHEN status = '" . SaleReturnStatus::COMPLETED->value . "' THEN refund_amount ELSE 0 END) as total_refund_amount,
                SUM(CASE WHEN status = '" . SaleReturnStatus::COMPLETED->value . "' THEN quantity_returned ELSE 0 END) as total_items_returned
            ")
            ->first();

        // The result will be a single model instance or null. Convert to array and handle null case.
        return $stats ? (array) $stats->getAttributes() : [
            'total_returns' => 0,
            'pending_returns' => 0,
            'completed_returns' => 0,
            'rejected_returns' => 0,
            'total_refund_amount' => 0,
            'total_items_returned' => 0,
        ];
    }

    /**
     * Get daily return counts for the chart.
     */
    private function getDailyReturnsChartData(Carbon $startDate, Carbon $endDate)
    {
        return SaleReturn::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();
    }

    /**
     * Get top returned products.
     */
    private function getTopReturnedProducts(Carbon $startDate, Carbon $endDate, int $limit = 10)
    {
        return SaleReturn::select('product_id')
            ->selectRaw('SUM(quantity_returned) as total_returned, SUM(refund_amount) as total_refund')
            ->with('product:id,name,sku') // Eager load only necessary columns
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', SaleReturnStatus::COMPLETED)
            ->groupBy('product_id')
            ->orderByDesc('total_returned')
            ->limit($limit)
            ->get();
    }

    /**
     * Get analysis of return reasons.
     */
    private function getReturnReasonsAnalysis(Carbon $startDate, Carbon $endDate)
    {
        $results = SaleReturn::select('reason')
            ->selectRaw('COUNT(*) as count, SUM(refund_amount) as total_amount')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', SaleReturnStatus::COMPLETED)
            ->whereNotNull('reason')
            ->groupBy('reason')
            ->orderByDesc('count')
            ->get();
        
        // Transformer les raisons en texte lisible
        return $results->map(function($item) {
            // Créer un attribut reason_text pour l'affichage
            $item->reason_text = $this->getReasonLabel($item->reason);
            return $item;
        });
    }

    /**
     * Obtenir le label en français pour une raison de retour
     */
    private function getReasonLabel($reason): string
    {
        // Si c'est déjà du texte libre, le retourner tel quel
        if (is_string($reason)) {
            // Mapper les valeurs communes vers des labels en français
            $commonReasons = [
                'defective' => 'Produit défectueux',
                'wrong_item' => 'Mauvais article livré',
                'damaged' => 'Produit endommagé',
                'not_as_described' => 'Non conforme à la description',
                'customer_changed_mind' => 'Client a changé d\'avis',
                'expired' => 'Produit périmé',
                'quality_issue' => 'Problème de qualité',
                'size_issue' => 'Problème de taille',
                'color_issue' => 'Problème de couleur',
                'duplicate_order' => 'Commande en double',
                'late_delivery' => 'Livraison tardive',
                'other' => 'Autre raison',
            ];
            
            // Retourner le label français si trouvé, sinon retourner la raison originale
            return $commonReasons[strtolower($reason)] ?? ucfirst($reason);
        }
        
        // Si c'est un enum, obtenir sa valeur
        if ($reason instanceof \BackedEnum) {
            return method_exists($reason, 'label') ? $reason->label() : $reason->value;
        }
        
        return (string) $reason;
    }

    /**
     * Apply common filters to the query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    private function applyFilters($query, Request $request): void
    {
        // General filters (can be used on index or pending page)
        if ($request->filled('status')) {
            $query->where('status', SaleReturnStatus::from($request->status));
        }

        if ($request->filled('sale_id')) {
            $query->where('sale_id', $request->sale_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filters specific to the pending returns page
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('sale_id', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($subQuery) use ($search) {
                      $subQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('sale.customer', function ($subQuery) use ($search) {
                      $subQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->input('reason'));
        }

        if ($request->filled('days')) {
            $days = (int) $request->input('days');
            if ($days > 0) {
                $query->where('created_at', '>=', now()->subDays($days - 1)->startOfDay());
            }
        }
    }

    /**
     * Get common statistics for returns.
     *
     * @param bool $includeAllTime
     * @return array
     */
    private function getStats(bool $includeAllTime = false): array
    {
        $stats = [
            'pending_count' => SaleReturn::pending()->count(),
            'completed_count' => SaleReturn::completed()->count(),
            'total_refunded' => SaleReturn::completed()->sum('refund_amount'),
        ];

        if ($includeAllTime) {
            $stats['total_returns'] = SaleReturn::count();
            $stats['rejected_returns'] = SaleReturn::rejected()->count();
        }

        return $stats;
    }
}