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
use Illuminate\Support\Facades\DB;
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
    public function store(Request $request) {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'delivery_date' => 'nullable|date',
            'billing_address' => 'nullable|string|max:1000',
            'delivery_address' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
            'customer_notes' => 'nullable|string|max:2000',
            'urgent' => 'nullable|boolean',
            'order_items' => 'required|array|min:1',
            'order_items.*.product_id' => 'required|exists:products,id',
            'order_items.*.quantity' => 'required|integer|min:1',
            'order_items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $subtotal = 0;
                foreach ($validated['order_items'] as $itemData) {
                    $subtotal += $itemData['price'] * $itemData['quantity'];
                }

                // You can implement more complex shipping/tax logic here
                $shippingCost = $subtotal > 50000 ? 0 : 2500; // Example logic
                $taxRate = config('app.tax_rate', 19.25);
                $taxAmount = $subtotal * ($taxRate / 100);
                $totalAmount = $subtotal + $shippingCost + $taxAmount;

                $order = Order::create([
                    'customer_id' => $validated['customer_id'],
                    'order_number' => $this->generateOrderNumber(),
                    'status' => OrderStatusEnum::PENDING->value,
                    'payment_status' => 'pending',
                    'payment_method' => 'invoice', // Default for OMS
                    'shipping_address' => $validated['delivery_address'],
                    'billing_address' => $validated['billing_address'],
                    'notes' => $validated['notes'],
                    'customer_notes' => $validated['customer_notes'],
                    'subtotal' => $subtotal,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'shipping_cost' => $shippingCost,
                    'total_amount' => $totalAmount,
                    'created_by' => Auth::id(),
                    'is_urgent' => $validated['urgent'] ?? false,
                ]);

                foreach ($validated['order_items'] as $itemData) {
                    $product = Product::find($itemData['product_id']);
                    $quantityToReserve = $itemData['quantity'];

                    if ($product->available_stock < $quantityToReserve && !$product->backorder_allowed) {
                        throw new \Exception("Stock insuffisant pour le produit: {$product->name}");
                    }

                    $order->items()->create([
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['price'],
                        'total_price' => $itemData['price'] * $itemData['quantity'],
                    ]);

                    // Here you would typically call a service to handle stock reservation
                    // For simplicity, we'll just decrement stock for now.
                    $product->decrement('quantity', $quantityToReserve);
                }

                return $order;
            });

            return response()->json([
                'message' => 'Commande créée avec succès!',
                'redirect_url' => route('orders.show', $order->id)
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur création commande OMS: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erreur lors de la création de la commande: ' . $e->getMessage()
            ], 500);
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