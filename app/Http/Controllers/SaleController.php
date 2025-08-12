<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\InventoryService;
use App\Services\SaleStatisticsService;
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Manages Point-of-Sale (POS) transactions.
 * A "Sale" represents an immediate, in-person transaction where items are paid for
 * and taken by the customer. Inventory is adjusted instantly. Sales can be cancelled
 * (destroy), which reverses the transaction and restores stock.
 */
class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SaleStatisticsService $statisticsService): View
    {
        // Calculate sales statistics using the dedicated service
        $salesStats = $statisticsService->calculateAll();

        // Fetch sales with items for performance (eager loading) and paginate
        $sales = Sale::with('items.product')->latest()->paginate(25);

        return view('sales.index', compact('sales', 'salesStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // The product list is now fetched dynamically via an API call on the frontend.
        // Pre-loading all products is no longer necessary.
        return view('sales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSaleRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // Get all product IDs from the request
            $productIds = array_column($validated['items'], 'product_id');
            // Fetch all products at once and key by ID for easy access.
            // lockForUpdate() is crucial to prevent race conditions on stock levels during the transaction.
            Product::whereIn('id', $productIds)->lockForUpdate()->get();

            // Stock availability is already checked in StoreSaleRequest.
            // We can now safely calculate the total amount.
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['price'];
            }

            // Create the sale
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create sale items and update inventory
            $inventoryAdjustments = [];
            
            foreach ($validated['items'] as $itemData) {
                // Create sale item
                $sale->items()->create([
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'price_at_sale' => $itemData['price'],
                    'total' => $itemData['quantity'] * $itemData['price'],
                ]);

                // Prepare inventory adjustment for bulk processing
                $inventoryAdjustments[] = [
                    'product_id' => $itemData['product_id'],
                    'quantity_change' => -$itemData['quantity'], // Negative for sale
                    'type' => 'sale',
                    'reason' => "Vente #{$sale->id} - {$itemData['quantity']} unité(s) vendue(s)"
                ];
            }

            // Process all inventory adjustments in bulk for better performance
            $inventoryService->recordBulkMovements($inventoryAdjustments);

            DB::commit();

            return redirect()
                ->route('sales.show', $sale)
                ->with('success', 'Vente enregistrée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                // Provide a user-friendly error message. The detailed error is logged.
                ->withErrors(['error' => 'Une erreur est survenue lors de la création de la vente. ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale): View
    {
        $sale->load('items.product', 'user');
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale): View
    {
        $sale->load('items.product');
        $products = Product::orderBy('name')->get();
        return view('sales.edit', compact('sale', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $sale->update($validated);

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Vente mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale, InventoryService $inventoryService): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Prepare an array of inventory changes for bulk restoration.
            $inventoryRestorations = $sale->items->map(function ($item) use ($sale) {
                return [
                    'product_id'      => $item->product_id,
                    'quantity_change' => $item->quantity, // Positive value to restore stock
                    'type'            => 'sale_cancellation',
                    'reason'          => "Annulation de la vente #{$sale->id}",
                ];
            })->all();

            // Process all inventory restorations in a single batch operation.
            $inventoryService->recordBulkMovements($inventoryRestorations);

            // Delete the sale (items will be deleted via cascade)
            $sale->delete();

            DB::commit();

            return redirect()
                ->route('sales.index')
                ->with('success', 'Vente supprimée et stock restauré avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withErrors(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }

    /**
     * Export sales data to CSV
     */
    public function export()
    {
        $sales = Sale::with('items.product')->get();
        
        $csvData = "ID,Date,Total Amount,Items\n";
        
        foreach ($sales as $sale) {
            $items = $sale->items->map(function($item) {
                return "{$item->product->name} ({$item->quantity} x {$item->price_at_sale})";
            })->implode('; ');
            
            $csvData .= sprintf(
                "%s,%s,%s,\"%s\"\n",
                $sale->id,
                $sale->created_at->format('Y-m-d H:i'),
                $sale->total_amount,
                $items
            );
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="sales_export_'.date('Y-m-d').'.csv"');
    }
}