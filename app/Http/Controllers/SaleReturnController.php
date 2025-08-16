<?php

namespace App\Http\Controllers;

use App\Events\SaleReturnApproved;
use App\Http\Requests\StoreSaleReturnRequest;
use App\Http\Requests\UpdateSaleReturnStatusRequest;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Services\ReturnStatisticsService;
use App\Models\SaleReturn;
use App\Models\Product;
use Carbon\Carbon;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleReturnController extends Controller
{
    /**
     * Display a listing of returns
     */
    public function index(ReturnStatisticsService $statisticsService)
    {
        // Calculate statistics using the dedicated service
        $stats = $statisticsService->calculateAll();
        
        // Get recent returns with relationships
        $returns = SaleReturn::with(['sale', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        // Pass the returns collection and expand the stats array into individual
        // variables for the view (e.g., $returnsToday, $returnRate, etc.).
        return view('sales.returns', compact('returns'))
            ->with($stats);
    }

    /**
     * Show the form for creating a new sale return.
     * This page allows a user to create a return for a specific sale.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $saleId = $request->query('sale_id');
        $sale = null;

        if ($saleId) {
            // Eager load items and their products to prevent N+1 queries
            $sale = Sale::with('items.product')->find($saleId);
        }

        return view('sales.returns.create', compact('sale', 'saleId'));
    }
    
    /**
     * Store a new return
     */
    public function store(StoreSaleReturnRequest $request)
    {
        // The validation is now handled by StoreSaleReturnRequest.
        // We can directly access the validated data.
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            // Create the return record
            $return = SaleReturn::create([
                'sale_id' => $validated['sale_id'],
                'product_id' => $validated['product_id'],
                'quantity_returned' => $validated['quantity_returned'],
                'reason' => $validated['reason'],
                'refund_amount' => $validated['refund_amount'],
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
    public function updateStatus(UpdateSaleReturnStatusRequest $request, SaleReturn $return, InventoryService $inventoryService)
    {
        // Validation and authorization (including valid status transitions)
        // are now handled by the UpdateSaleReturnStatusRequest Form Request.

        DB::transaction(function () use ($return, $request, $inventoryService) {
            $newStatus = $request->validated()['status'];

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

            // Dispatch the event if the return was approved
            if ($newStatus === 'approved') {
                SaleReturnApproved::dispatch($return);
            }
        });
        
        return redirect()->back()->with('success', 'Statut du retour mis à jour avec succès.');
    }
    
    /**
     * Get sale details for return form - FIXED VERSION
     */
    public function getSaleDetails($saleId)
    {
        try {
            // Use find() instead of findOrFail() to handle missing records gracefully
            $sale = Sale::with('items.product')->find($saleId);
            
            // If sale doesn't exist, return an error response
            if (!$sale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vente non trouvée avec l\'ID: ' . $saleId
                ], 404);
            }
            
            // If sale exists but has no items, handle it appropriately
            if ($sale->items->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette vente ne contient aucun article.'
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'created_at' => $sale->created_at->format('d/m/Y H:i'),
                    'total_amount' => $sale->total_amount,
                    'customer_name' => $sale->customer ? $sale->customer->name : 'Client supprimé'
                ],
                'items' => $sale->items->map(function ($item) {
                    // Add a check for a soft-deleted product to prevent errors.
                    // If $item->product is null, we'll use a default string.
                    return [
                        'product_id' => $item->product_id,
                        'product_name' => $item->product ? $item->product->name : 'Produit supprimé',
                        'quantity_sold' => $item->quantity,
                        'unit_price' => $item->price_at_sale,
                        'total_price' => $item->total
                    ];
                })
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error in getSaleDetails: ' . $e->getMessage(), [
                'sale_id' => $saleId,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du chargement des détails de la vente.'
            ], 500);
        }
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