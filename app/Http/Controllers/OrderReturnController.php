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
     * Display a listing of all returns across all orders.
     */
    public function indexAll(Request $request): View
    {
        try {
            Log::info('OrderReturnController@indexAll method called');
            
            $query = OrderReturn::with(['order', 'product', 'processedBy'])
                ->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $returns = $query->paginate(20);
            
            Log::info('Returns found: ' . $returns->count());

            // Use a specific view for global returns
            return view('order-returns.index', compact('returns'));
        } catch (\Exception $e) {
            Log::error('Error in OrderReturnController@indexAll: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $returns = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]), 
                0, 
                20, 
                1, 
                ['path' => request()->url()]
            );
            
            return view('order-returns.index', compact('returns'))
                ->with('error', 'Une erreur est survenue lors du chargement des retours.');
        }
    }

    /**
     * Display a listing of returns for a specific order.
     */
    public function index(Order $order, Request $request): View
    {
        $query = OrderReturn::with(['product', 'processedBy'])
            ->where('order_id', $order->id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(20);

        return view('orders.returns.index', compact('returns', 'order'));
    }

    /**
     * Show the form for creating a new return.
     */
    public function create(Request $request): View
    {
        $orderId = $request->query('order_id');
        $order = $orderId ? Order::with('items.product')->find($orderId) : null;

        return view('order-returns.create', compact('order'));
    }

    /**
     * Store a newly created return in storage.
     */
    public function store(Request $request): RedirectResponse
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
            DB::transaction(function () use ($validated) {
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
                        'notes' => $validated['notes'],
                    ]);
                }
            });

            return redirect()->route('order-returns.index')->with('success', 'Retour enregistré avec succès. En attente d\'approbation.');
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création du retour de commande: " . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement du retour. ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified return (global view).
     */
    public function showGlobal(OrderReturn $return): View
    {
        $return->load(['order.user', 'product.category', 'processedBy']);
        return view('order-returns.show', compact('return'));
    }

    /**
     * Display the specified return (order-specific view).
     */
    public function show(Order $order, OrderReturn $return): View
    {
        $return->load(['order.user', 'product.category', 'processedBy']);
        return view('orders.returns.show', compact('return', 'order'));
    }

    /**
     * Update the status of the specified return (global).
     */
    public function updateStatusGlobal(Request $request, OrderReturn $return, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:approved,rejected',
        ]);

        // Prevent re-processing a return that is no longer pending.
        if ($return->status !== 'pending') {
            return back()->withErrors(['error' => 'Ce retour a déjà été traité et son statut ne peut plus être modifié.']);
        }

        DB::transaction(function () use ($return, $validated, $inventoryService) {
            $newStatus = $validated['status'];

            // If the return is approved, update the product stock.
            if ($newStatus === 'approved') {
                $inventoryService->recordMovement(
                    $return->product,
                    $return->quantity_returned, // Positive quantity to add back to stock
                    'order_return_approved',
                    "Retour de commande approuvé #{$return->id} pour la commande #{$return->order_id}"
                );
            }

            $return->status = $newStatus;
            $return->processed_by = Auth::id();
            $return->processed_at = now();
            $return->save();
        });

        return back()->with('success', 'Le statut du retour a été mis à jour.');
    }

    /**
     * Update the status of the specified return (order-specific).
     */
    public function updateStatus(Request $request, Order $order, OrderReturn $return, InventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:approved,rejected',
        ]);

        // Prevent re-processing a return that is no longer pending.
        if ($return->status !== 'pending') {
            return back()->withErrors(['error' => 'Ce retour a déjà été traité et son statut ne peut plus être modifié.']);
        }

        DB::transaction(function () use ($return, $validated, $inventoryService) {
            $newStatus = $validated['status'];

            // If the return is approved, update the product stock.
            if ($newStatus === 'approved') {
                $inventoryService->recordMovement(
                    $return->product,
                    $return->quantity_returned, // Positive quantity to add back to stock
                    'order_return_approved',
                    "Retour de commande approuvé #{$return->id} pour la commande #{$return->order_id}"
                );
            }

            $return->status = $newStatus;
            $return->processed_by = Auth::id();
            $return->processed_at = now();
            $return->save();
        });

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