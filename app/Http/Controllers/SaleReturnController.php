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
use App\Http\Requests\StoreSaleReturnRequest;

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
        $query = SaleReturn::with(['sale', 'product', 'processedBy', 'saleItem']);

        // Filtres optionnels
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

        $returns = $query->orderBy('created_at', 'desc')->paginate(20);

        // Add these statistics
        $stats = [
            'pending_count' => SaleReturn::where('status', 'pending')->count(),
            'completed_count' => SaleReturn::where('status', 'completed')->count(),
            'total_refunded' => SaleReturn::where('status', 'completed')->sum('refund_amount'),
        ];

        return view('sales.returns.index', compact('returns', 'stats'));
    }

    public function pending(Request $request)
    {
        $query = SaleReturn::with(['sale', 'product', 'processedBy', 'saleItem'])
                        ->where('status', 'pending');

        // Filtres optionnels
        if ($request->filled('sale_id')) {
            $query->where('sale_id', $request->sale_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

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
                    'status' => 'completed'
                ]);

                // Remettre en stock
                $saleItem->product->increment('quantity', $quantityToReturn);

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

            $message = "Retours traités avec succès ! " . count($processedReturns) . " article(s) retourné(s) pour un montant total de " . number_format($totalRefundAmount, 2) . " FCFA.";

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

    public function show($id)
    {
        $return = SaleReturn::with([
            'sale.items.product', 
            'product', 
            'saleItem', 
            'processedBy'
        ])->findOrFail($id);
        
        return view('sales.returns.show', compact('return'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,rejected'
        ]);

        $return = SaleReturn::findOrFail($id);
        $oldStatus = $return->status;
        
        DB::beginTransaction();
        try {
            // Si on passe de 'completed' à 'rejected', il faut retirer du stock
            if ($oldStatus === 'completed' && $request->status === 'rejected') {
                $return->product->decrement('quantity', $return->quantity_returned);
            }
            // Si on passe de 'rejected' à 'completed', il faut remettre en stock
            elseif ($oldStatus === 'rejected' && $request->status === 'completed') {
                $return->product->increment('quantity', $return->quantity_returned);
            }

            $return->update(['status' => $request->status]);

            DB::commit();

            Log::info("Statut de retour mis à jour", [
                'return_id' => $return->id,
                'old_status' => $oldStatus,
                'new_status' => $request->status,
                'user_id' => Auth::id()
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
            
            $items = $sale->items->map(function ($item) use ($sale) {
                $alreadyReturned = $sale->returns()
                    ->where('sale_item_id', $item->id)
                    ->where('status', '!=', 'rejected')
                    ->sum('quantity_returned');
                    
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
        $stats = [
            'total_returns' => SaleReturn::count(),
            'pending_returns' => SaleReturn::where('status', 'pending')->count(),
            'completed_returns' => SaleReturn::where('status', 'completed')->count(),
            'rejected_returns' => SaleReturn::where('status', 'rejected')->count(),
            'total_refund_amount' => SaleReturn::where('status', 'completed')->sum('refund_amount'),
            'returns_this_month' => SaleReturn::whereMonth('created_at', now()->month)
                                            ->whereYear('created_at', now()->year)
                                            ->count(),
        ];

        return response()->json($stats);
    }

    public function reports(Request $request)
    {
        // Période d'analyse (par défaut : 30 derniers jours)
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Statistiques générales
        $stats = [
            'total_returns' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])->count(),
            'pending_returns' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])
                                        ->where('status', 'pending')->count(),
            'completed_returns' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])
                                            ->where('status', 'completed')->count(),
            'rejected_returns' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])
                                        ->where('status', 'rejected')->count(),
            'total_refund_amount' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])
                                            ->where('status', 'completed')
                                            ->sum('refund_amount'),
            'total_items_returned' => SaleReturn::whereBetween('created_at', [$startDate, $endDate])
                                            ->where('status', 'completed')
                                            ->sum('quantity_returned'),
        ];

        // Évolution quotidienne des retours
        $dailyReturns = SaleReturn::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                ->whereBetween('created_at', [$startDate, $endDate])
                                ->groupBy(DB::raw('DATE(created_at)'))
                                ->orderBy('date')
                                ->get();

        // Top des produits retournés
        $topReturnedProducts = SaleReturn::select('product_id')
                                    ->selectRaw('SUM(quantity_returned) as total_returned')
                                    ->selectRaw('SUM(refund_amount) as total_refund')
                                    ->with('product')
                                    ->whereBetween('created_at', [$startDate, $endDate])
                                    ->where('status', 'completed')
                                    ->groupBy('product_id')
                                    ->orderByDesc('total_returned')
                                    ->limit(10)
                                    ->get();

        // Analyse des motifs de retour
        $returnReasons = SaleReturn::select('reason')
                                ->selectRaw('COUNT(*) as count')
                                ->selectRaw('SUM(refund_amount) as total_amount')
                                ->whereBetween('created_at', [$startDate, $endDate])
                                ->where('status', 'completed')
                                ->groupBy('reason')
                                ->orderByDesc('count')
                                ->get();

        return view('sales.returns.reports', compact(
            'stats',
            'dailyReturns', 
            'topReturnedProducts',
            'returnReasons',
            'startDate',
            'endDate'
        ));
    }
}