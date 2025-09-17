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

class SaleReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-retours-ventes')->only(['index', 'pending', 'show', 'reports', 'getSaleDetails', 'getReturnStatistics']);
        $this->middleware('can:creer-retours-ventes')->only(['create', 'store']);
        $this->middleware('can:modifier-retours-ventes')->only('updateStatus');
        // Il n'y a pas de méthode destroy, donc pas de permission 'supprimer-retours-ventes' ici.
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
                        ->where('status', 'pending');

        $this->applyFilters($query, $request);
        
        $returns = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('sales.returns.pending', compact('returns'));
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
            ->where('status', '!=', 'rejected') // Ne pas compter les retours rejetés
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
                    'status' => 'pending' // Change status to pending for review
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
        $request->validate([
            'status' => 'required|in:pending,completed,rejected'
        ]);

        $oldStatus = $return->status;
        $newStatus = $request->status;

        DB::beginTransaction();
        try {
            // Si on passe de 'completed' à 'rejected', il faut retirer du stock
            if ($oldStatus === 'completed' && $request->status === 'rejected') {
                $return->product->decrement('quantity', $return->quantity_returned);
            }
            // Si on passe de 'rejected' à 'completed', il faut remettre en stock
            elseif ($oldStatus !== 'completed' && $newStatus === 'completed') {
                $return->product->increment('quantity', $return->quantity_returned);
            }

            $return->update(['status' => $newStatus]);

            DB::commit();

            Log::info("Statut de retour mis à jour", [
                'return_id' => $return->id,
                'old_status' => $oldStatus,
                'new_status' => $request->status,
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

    public function getSaleDetails($saleId)
    {
        try {
            $sale = Sale::with(['items.product', 'returns'])->findOrFail($saleId);
            
            // Calculate already returned quantities for each sale item
            // $alreadyReturned = 0; // This variable is not used directly, removed.
            $existingReturns = SaleReturn::where('sale_id', $sale->id)
                ->where('status', '!=', 'rejected')
                ->select('sale_item_id', DB::raw('SUM(quantity_returned) as total_returned'))
                ->groupBy('sale_item_id')->get()->keyBy('sale_item_id');

            $items = $sale->items->map(function ($item) use ($sale) {
                 return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_code' => $item->product->code ?? '',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'already_returned' => ($existingReturns->get($item->id)->total_returned ?? 0),
                    'available_for_return' => $item->available_for_return
                 ];
            });

            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'total_amount' => $sale->total_amount,
                    'created_at' => $sale->created_at->format('d/m/Y H:i'),
                    'customer_name' => $sale->customer->name ?? 'Client anonyme'
                ],
                'items' => $items
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Vente introuvable ou erreur lors du chargement.'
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
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_returns,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_returns,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_returns,
                SUM(CASE WHEN status = 'completed' THEN refund_amount ELSE 0 END) as total_refund_amount,
                SUM(CASE WHEN status = 'completed' THEN quantity_returned ELSE 0 END) as total_items_returned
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
            ->where('status', 'completed')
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
        return SaleReturn::select('reason')
            ->selectRaw('COUNT(*) as count, SUM(refund_amount) as total_amount')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->whereNotNull('reason') // Good practice to exclude null reasons
            ->groupBy('reason')
            ->orderByDesc('count')
            ->get();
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
        if ($request->filled('status')) {
            $query->where('status', $request->status);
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
            'pending_count' => SaleReturn::where('status', 'pending')->count(),
            'completed_count' => SaleReturn::where('status', 'completed')->count(),
            'total_refunded' => SaleReturn::where('status', 'completed')->sum('refund_amount'),
        ];

        if ($includeAllTime) {
            $stats['total_returns'] = SaleReturn::count();
            $stats['rejected_returns'] = SaleReturn::where('status', 'rejected')->count();
        }

        return $stats;
    }
}