<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rules\Enum;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource, with optional status filtering.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request): View
    {
        // 1. Validate that the incoming 'status' is a valid case of our enum.
        // This prevents errors and invalid filter values.
        $validated = $request->validate([
            'status' => ['sometimes', 'nullable', new Enum(OrderStatusEnum::class)],
            'payment_status' => ['sometimes', 'nullable', 'string'],
            'search' => ['sometimes', 'nullable', 'string'],
            'date_from' => ['sometimes', 'nullable', 'date'],
            'date_to' => ['sometimes', 'nullable', 'date'],
        ]);

        $currentStatus = $validated['status'] ?? null;

        // 2. Start building the query, eager-loading relationships for performance.
        $ordersQuery = Order::with(['customer', 'items.product'])->latest();

        // 3. Apply search filter
        if ($request->filled('search')) {
            $search = $validated['search'];
            $ordersQuery->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 4. Conditionally apply the status filter only if a valid status is present.
        $ordersQuery->when($currentStatus, function ($query, $status) {
            return $query->where('status', $status);
        });

        // 5. Apply payment status filter
        if ($request->filled('payment_status')) {
            $ordersQuery->where('payment_status', $validated['payment_status']);
        }

        // 6. Apply date range filters
        if ($request->filled('date_from')) {
            $ordersQuery->whereDate('created_at', '>=', $validated['date_from']);
        }

        if ($request->filled('date_to')) {
            $ordersQuery->whereDate('created_at', '<=', $validated['date_to']);
        }

        // 7. Paginate the results and append the query string to maintain filters on pagination links.
        $orders = $ordersQuery->paginate(15)->withQueryString();

        // 8. Get all possible statuses to build the filter UI in the view.
        $statuses = OrderStatusEnum::cases();

        // 9. Calculate statistics for the dashboard
        $stats = $this->calculateStats();

        return view('orders.index', compact('orders', 'statuses', 'currentStatus', 'stats'));
    }

    /**
     * Show the form for creating a new order.
     */
    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status', 'active')
                          ->where('quantity', '>', 0)
                          ->orderBy('name')
                          ->get();

        return view('orders.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'shipping_cost' => 'nullable|numeric|min:0',
            'apply_tax' => 'nullable|boolean',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            // Déterminer le taux de TVA
            $taxRate = 0;
            if ($request->apply_tax) {
                $taxRate = $request->tax_rate ?? config('app.tax_rate', 19.25);
            }

            // Créer la commande
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'order_number' => $this->generateOrderNumber(),
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
                'subtotal' => 0,
                'tax_rate' => $taxRate,
                'tax_amount' => 0,
                'shipping_cost' => $request->shipping_cost ?? 0,
                'total_amount' => 0,
                'created_by' => Auth::id(),
            ]);

            $subtotal = 0;

            // Ajouter les items à la commande
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Vérifier la disponibilité du stock
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit: {$product->name}");
                }

                $unitPrice = $item['unit_price'];
                $totalPrice = $unitPrice * $item['quantity'];
                $subtotal += $totalPrice;

                // Créer l'item de commande
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // Décrémenter le stock
                $product->decrement('quantity', $item['quantity']);
            }

            // Calculer les totaux
            $taxAmount = ($subtotal * $taxRate) / 100;
            $totalAmount = $subtotal + $taxAmount + $order->shipping_cost;

            // Mettre à jour la commande avec les totaux
            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
            ]);

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Commande créée avec succès !');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    /**
     * Generate a unique order number
     */
    private function generateOrderNumber()
    {
        $prefix = 'CMD';
        $year = date('Y');
        $month = date('m');
        
        // Trouver le dernier numéro de commande du mois
        $lastOrder = Order::where('order_number', 'like', "{$prefix}-{$year}{$month}%")
                          ->orderBy('order_number', 'desc')
                          ->first();

        if ($lastOrder) {
            // Extraire le numéro séquentiel et l'incrémenter
            $lastNumber = intval(substr($lastOrder->order_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . '-' . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Search for products for the order creation screen.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchProducts(Request $request)
    {
        try {
            $request->validate([
                'q' => 'sometimes|string|min:1|max:255',
            ]);

            $query = trim($request->get('q', ''));

            $products = Product::query();
            
            if ($query) {
                $products->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('code', 'LIKE', "%{$query}%")
                      ->orWhere('barcode', 'LIKE', "%{$query}%");
                });
            }

            $results = $products
                ->limit(20)
                ->get(['id', 'name', 'code', 'price', 'quantity'])
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->code,
                        'price' => (float) ($product->price ?? 0),
                        'quantity' => (int) ($product->quantity ?? 0),
                    ];
                });
            
            return response()->json($results);
        } catch (\Exception $e) {
            Log::error('Erreur recherche produits OMS: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    /**
     * Calculate order statistics
     */
    private function calculateStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $currentDate = Carbon::now();

        return [
            'monthly_orders' => Order::where('created_at', '>=', $currentMonth)->count(),
            
            'monthly_revenue' => Order::where('created_at', '>=', $currentMonth)
                ->where('status', '!=', 'cancelled')
                ->sum('total_amount'),
            
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed', 'preparing'])
                ->count(),
            
            'overdue_orders' => Order::where('status', '!=', 'delivered')
                ->where('status', '!=', 'cancelled')
                ->where('created_at', '<', $currentDate->subDays(7))
                ->count(),
        ];
    }

    /**
     * Show order details
     */
    public function show($id)
    {
        $orderDetail = Order::with(['customer', 'items.product'])->findOrFail($id);
        $stats = $this->calculateStats();
        $orders = collect(); // Empty collection for the main table

        return view('orders.index', compact('orderDetail', 'stats', 'orders'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        // You might want to add order history tracking here
        // OrderHistory::create([
        //     'order_id' => $order->id,
        //     'status' => $request->status,
        //     'description' => "Order status updated to " . $request->status,
        //     'created_by' => auth()->id()
        // ]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully'
        ]);
    }

    /**
     * Cancel an order
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255'
        ]);

        $order = Order::findOrFail($id);
        $order->status = 'cancelled';
        $order->cancellation_reason = $request->reason;
        $order->cancelled_at = Carbon::now();
        $order->save();

        // Restore stock quantities if needed
        foreach ($order->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    }

    /**
     * Delete an order
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Only allow deletion of cancelled orders
        if ($order->status !== 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Only cancelled orders can be deleted'
            ]);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order deleted successfully'
        ]);
    }
}