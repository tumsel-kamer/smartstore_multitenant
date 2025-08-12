<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderReturnController extends Controller
{
    /**
     * Display a listing of the returns.
     */
    public function index(Request $request): View
    {
        $query = OrderReturn::with(['order', 'product', 'processedBy'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(20);

        // Assuming your views are in a 'returns' folder, e.g., resources/views/returns/index.blade.php
        return view('returns.index', compact('returns'));
    }

    /**
     * Show the form for creating a new return.
     */
    public function create(Request $request): View
    {
        $orderId = $request->query('order_id');
        $order = $orderId ? Order::with('items.product')->find($orderId) : null;

        return view('returns.create', compact('order'));
    }

    /**
     * Store a newly created return in storage.
     */
    public function store(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_returned' => 'required|integer|min:1',
            'items.*.reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($validated, $inventoryService) {
                $order = Order::with('items')->findOrFail($validated['order_id']);
                $orderItems = $order->items->keyBy('product_id');

                foreach ($validated['items'] as $itemData) {
                    $orderItem = $orderItems->get($itemData['product_id']);

                    if (!$orderItem || $itemData['quantity_returned'] > $orderItem->quantity) {
                        throw new \Exception("La quantité retournée pour le produit ID {$itemData['product_id']} dépasse la quantité achetée.");
                    }

                    $return = OrderReturn::create([
                        'order_id' => $validated['order_id'],
                        'product_id' => $itemData['product_id'],
                        'quantity_returned' => $itemData['quantity_returned'],
                        'reason' => $itemData['reason'],
                        'status' => 'pending', // Default status
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                        'notes' => $validated['notes'],
                    ]);

                    // Add returned quantity back to stock
                    $inventoryService->recordMovement($orderItem->product, $itemData['quantity_returned'], 'order_return', "Retour pour commande #{$order->id}");
                }
            });

            return redirect()->route('orders.returns.index')->with('success', 'Retour enregistré avec succès. Le stock a été mis à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création du retour: " . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement du retour. ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified return.
     */
    public function show(OrderReturn $return): View
    {
        $return->load(['order.user', 'product.category', 'processedBy']);
        return view('returns.show', compact('return'));
    }

    /**
     * Update the status of the specified return.
     */
    public function updateStatus(Request $request, OrderReturn $return): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected,refunded',
        ]);

        $return->update([
            'status' => $validated['status'],
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Le statut du retour a été mis à jour.');
    }

    /**
     * Fetch order details for AJAX calls on the return creation page.
     */
    public function getOrderDetails(Order $order): JsonResponse
    {
        $order->load('items.product');
        return response()->json($order);
    }
}