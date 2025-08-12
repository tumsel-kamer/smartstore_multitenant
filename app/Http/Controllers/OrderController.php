<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\SaleStatisticsService; // Note: Consider renaming to OrderStatisticsService
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SaleStatisticsService $statisticsService): View
    {
        // Calculate sales statistics using the dedicated service
        $salesStats = $statisticsService->calculateAll();

        // Fetch sales with items for performance (eager loading) and paginate
        $orders = Order::with('items.product', 'user')->latest()->paginate(25);

        return view('orders.index', compact('orders', 'salesStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // The product list is now fetched dynamically via an API call on the frontend.
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $order = $orderService->createOrder($validated);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande enregistrée avec succès !');

        } catch (\Exception $e) {
            // The service uses a transaction, so no need for DB::rollBack() here.
            Log::error('Order creation failed: ' . $e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de la création de la commande. Veuillez réessayer.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        $order->load('items.product', 'user');
        return view('orders.show', compact('order'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order, InventoryService $inventoryService): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Prepare an array of inventory changes for bulk restoration.
            $inventoryRestorations = $order->items->map(function ($item) use ($order) {
                return [
                    'product_id'      => $item->product_id,
                    'quantity_change' => $item->quantity, // Positive value to restore stock
                    'type'            => 'sale_cancellation',
                    'reason'          => "Annulation de la commande #{$order->id}",
                ];
            })->all();

            // Process all inventory restorations in a single batch operation.
            $inventoryService->recordBulkMovements($inventoryRestorations);

            // Delete the order (items will be deleted via cascade)
            $order->delete();

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Commande supprimée et stock restauré avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order deletion failed: ' . $e->getMessage(), ['exception' => $e]);
            return back()
                ->withErrors(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }

    /**
     * Export sales data to CSV
     */
    public function export()
    {
        $orders = Order::with('items.product')->get();

        $csvData = "ID,Date,Total Price,Status,Items\n";

        foreach ($orders as $order) {
            $items = $order->items->map(function($item) {
                return "{$item->product->name} ({$item->quantity} x {$item->price})";
            })->implode('; ');

            $csvData .= sprintf(
                "%s,%s,%s,%s,\"%s\"\n",
                $order->id,
                $order->created_at->format('Y-m-d H:i'),
                $order->total_price,
                $order->status,
                $items
            );
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="orders_export_'.date('Y-m-d').'.csv"');
    }
}