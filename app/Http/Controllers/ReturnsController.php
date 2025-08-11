<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Product;
use Carbon\Carbon;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnsController extends Controller
{
    /**
     * Display a listing of returns
     */
    public function index()
    {
        // Get returns statistics
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        // Optimized: Combine multiple stats queries into one for better performance
        $returnStats = SaleReturn::toBase()
            ->selectRaw("
                COUNT(id) as totalReturns,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as returnsThisMonth,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as returnsToday,
                SUM(CASE WHEN created_at >= ? THEN refund_amount ELSE 0 END) as valueReturnedToday
            ", [$thisMonth, $today, $today])
            ->first();

        $returnsToday = $returnStats->returnsToday ?? 0;
        $valueReturnedToday = $returnStats->valueReturnedToday ?? 0.0;
        $returnsThisMonth = $returnStats->returnsThisMonth ?? 0;
        $totalReturns = $returnStats->totalReturns ?? 0;

        // Calculate return rate (returns vs sales)
        $totalSales = Sale::count();
        $returnRate = $totalSales > 0 ? round(($totalReturns / $totalSales) * 100, 2) : 0;
        
        // Get recent returns with relationships
        $returns = SaleReturn::with(['sale', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('sales.returns', compact(
            'returns',
            'returnsToday',
            'valueReturnedToday',
            'returnsThisMonth',
            'returnRate'
        ));
    }
    
    /**
     * Store a new return
     */
    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity_returned' => 'required|integer|min:1',
            'reason' => 'required|string|max:500',
            'refund_amount' => 'required|numeric|min:0'
        ]);
        
        // Validate that the product exists in the sale
        $sale = Sale::with('items')->find($request->sale_id);
        
        if (!$sale) {
            return back()->withErrors(['sale_id' => 'Vente non trouvée.']);
        }
        
        $saleItem = $sale->items->where('product_id', $request->product_id)->first();
            
        if (!$saleItem) {
            return back()->withErrors(['product_id' => 'Ce produit ne fait pas partie de cette vente.']);
        }
        
        // Validate quantity
        $alreadyReturned = SaleReturn::where('sale_id', $request->sale_id)
            ->where('product_id', $request->product_id)
            ->where('status', '!=', 'rejected')
            ->sum('quantity_returned');
            
        if ($alreadyReturned + $request->quantity_returned > $saleItem->quantity) {
            return back()->withErrors(['quantity_returned' => 'Quantité de retour trop élevée.']);
        }
        
        DB::transaction(function () use ($request) {
            // Create the return record
            $return = SaleReturn::create([
                'sale_id' => $request->sale_id,
                'product_id' => $request->product_id,
                'quantity_returned' => $request->quantity_returned,
                'reason' => $request->reason,
                'refund_amount' => $request->refund_amount,
                'status' => 'pending',
                'processed_by' => Auth::id()
            ]);
        });
        
        return redirect()->route('sales.returns.index')
            ->with('success', 'Demande de retour enregistrée. En attente d\'approbation.');
    }
    
    /**
     * Update return status
     */
    public function updateStatus(Request $request, $id, InventoryService $inventoryService)
    {
        $request->validate([
            // A user should only be able to approve or reject a pending return.
            'status' => 'required|in:approved,rejected'
        ]);
        
        $return = SaleReturn::findOrFail($id);

        // Prevent re-processing a return that is no longer pending.
        // This is a critical check to avoid duplicate stock updates.
        if ($return->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Ce retour a déjà été traité et son statut ne peut plus être modifié.');
        }

        DB::transaction(function () use ($return, $request, $inventoryService) {
            $newStatus = $request->status;

            // If the return is approved, update the product stock.
            if ($newStatus === 'approved') {
                $inventoryService->recordMovement(
                    $return->product,
                    $return->quantity_returned, // Positive quantity to add back to stock
                    'return_approved',
                    "Retour approuvé pour la vente #{$return->sale_id}"
                );
            }

            // Finally, update the return's status.
            $return->update([
                'status' => $newStatus,
                'processed_at' => now(),
                'processed_by' => Auth::id()
            ]);
        });
        
        return redirect()->back()->with('success', 'Statut du retour mis à jour avec succès.');
    }
    
    /**
     * Get sale details for return form
     */
    public function getSaleDetails($saleId)
    {
        $sale = Sale::with('items.product')->findOrFail($saleId);
        
        return response()->json([
            'sale' => [
                'id' => $sale->id,
                'created_at' => $sale->created_at,
                'total_amount' => $sale->total_amount
            ],
            'items' => $sale->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity_sold' => $item->quantity,
                    'unit_price' => $item->price_at_sale,
                    'total_price' => $item->total
                ];
            })
        ]);
    }
    
    /**
     * Get return details for view modal
     */
    public function show(SaleReturn $return)
    {
        // Eager load relationships for efficiency
        $return->load(['product', 'sale', 'processor']);

        // Format the data for the frontend
        $returnData = [
            'id' => $return->id,
            'sale_id' => $return->sale_id,
            'sale_link' => $return->sale_id ? route('sales.show', $return->sale_id) : '#',
            'product_name' => $return->product ? $return->product->name : 'Produit supprimé',
            'quantity_returned' => $return->quantity_returned,
            'refund_amount' => number_format((float) $return->refund_amount, 2) . ' €',
            'reason' => nl2br(e($return->reason)),
            'status' => $return->formatted_status,
            'status_class' => $return->status_badge_class,
            'created_at' => $return->created_at->format('d/m/Y H:i'),
            'processed_by' => $return->processor ? $return->processor->name : 'N/A',
            'processed_at' => $return->processed_at ? $return->processed_at->format('d/m/Y H:i') : 'N/A',
        ];

        return response()->json($returnData);
    }
}