<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Calculate sales statistics
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Optimized: Combine 4 stats queries into a single, index-friendly query.
        $statsQuery = Sale::toBase()
            ->where('created_at', '>=', $startOfMonth)
            ->selectRaw('
                count(id) as month_count,
                sum(total_amount) as month_revenue,
                count(case when created_at >= ? then 1 end) as today_count,
                sum(case when created_at >= ? then total_amount else 0 end) as today_revenue
            ', [$today, $today])
            ->first();

        $salesStats = [
            'today_count'   => $statsQuery->today_count ?? 0,
            'today_revenue' => $statsQuery->today_revenue ?? 0.0,
            'month_count'   => $statsQuery->month_count ?? 0,
            'month_revenue' => $statsQuery->month_revenue ?? 0.0,
        ];

        // Fetch sales with items for performance (eager loading) and paginate
        $sales = Sale::with('items.product')->latest()->paginate(25);

        return view('sales.index', compact('sales', 'salesStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $products = Product::where('quantity', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'items.required' => 'Vous devez ajouter au moins un produit à la vente.',
            'items.*.product_id.required' => 'Un produit est manquant.',
            'items.*.quantity.min' => 'La quantité doit être d\'au moins 1.',
        ]);

        try {
            DB::beginTransaction();

            // Get all product IDs from the request
            $productIds = array_column($validated['items'], 'product_id');
            // Fetch all products at once and key by ID for easy access.
            // lockForUpdate() prevents race conditions on stock levels during the transaction.
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            // Check stock availability and calculate total amount
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);

                if (!$product) {
                    // This case should ideally not be hit due to 'exists:products,id' validation
                    throw new \Exception("Produit avec ID {$item['product_id']} non trouvé.");
                }
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit : {$product->name}. Stock disponible : {$product->quantity}.");
                }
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
                ->withErrors(['error' => $e->getMessage()]);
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
}