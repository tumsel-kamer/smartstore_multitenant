<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\InventoryService;
use App\Services\SaleStatisticsService;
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

        // Fetch sales with customer and items for performance (eager loading) and paginate
        $sales = Sale::with('customer', 'items.product')->latest()->paginate(25);

        return view('sales.index', compact('sales', 'salesStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Fetch customers and products for the dropdowns in the form.
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('quantity', '>', 0)->orderBy('name')->get();

        return view('sales.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            // Get all product IDs from the request and fetch them with a lock
            $productIds = array_column($validated['items'], 'product_id');
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            $subTotal = 0;
            $saleItemsData = [];
            $inventoryAdjustments = [];

            // Validate stock and prepare data
            foreach ($validated['items'] as $itemData) {
                $product = $products->get($itemData['product_id']);
                $quantity = (int)$itemData['quantity'];

                if (!$product) {
                    throw new \Exception("Produit avec ID {$itemData['product_id']} non trouvé.");
                }

                if ($product->quantity < $quantity) {
                    throw new \Exception("Stock insuffisant pour le produit : {$product->name}. Demandé : {$quantity}, Disponible : {$product->quantity}.");
                }

                // Use the submitted price if available and not empty, otherwise fall back to the database price.
                // This allows for on-the-fly price adjustments during a sale.
                $price = $itemData['price'] ?? $product->price;
                $itemTotal = $quantity * $price;
                $subTotal += $itemTotal;

                // Prepare data for creating SaleItem
                $saleItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price_at_sale' => $price,
                    'total' => $itemTotal,
                ];

                // Prepare inventory adjustment for bulk processing
                $inventoryAdjustments[] = [
                    'product_id' => $product->id,
                    'quantity_change' => -$quantity, // Negative for sale
                    'type' => 'sale',
                    'reason' => "Vente" // Reason will be updated with Sale ID later
                ];
            }

            // Calculate final total with discount
            $discountPercentage = $validated['discount_percentage'] ?? 0;
            $discountAmount = ($subTotal * $discountPercentage) / 100;
            $totalAmount = $subTotal - $discountAmount;

            // Create the sale
            $sale = Sale::create([
                'customer_id' => $validated['customer_id'],
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'subtotal' => $subTotal,
                'discount_percentage' => $discountPercentage,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create sale items in bulk
            $sale->items()->createMany($saleItemsData);

            // Process all inventory adjustments in bulk for better performance
            // Add sale ID to reason
            array_walk($inventoryAdjustments, fn(&$adj) => $adj['reason'] = "Vente #{$sale->id}");
            $inventoryService->recordBulkMovements($inventoryAdjustments);

            DB::commit();

            return redirect()
                ->route('sales.show', $sale)
                ->with('success', 'Vente enregistrée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de la création de la vente: ' . $e->getMessage()]);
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