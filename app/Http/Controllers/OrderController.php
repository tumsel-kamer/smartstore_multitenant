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
    public function __construct()
    {
        $this->middleware('auth');
        // Add permissions middleware if needed
        // $this->middleware('can:voir-commandes')->only(['index', 'show']);
        // $this->middleware('can:creer-commandes')->only(['create', 'store']);
    }

    /**
     * Display a listing of the resource, with optional status filtering.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'nullable', new Enum(OrderStatusEnum::class)],
            'payment_status' => ['sometimes', 'nullable', 'string'],
            'search' => ['sometimes', 'nullable', 'string'],
            'date_from' => ['sometimes', 'nullable', 'date'],
            'date_to' => ['sometimes', 'nullable', 'date'],
        ]);

        $currentStatus = $validated['status'] ?? null;

        // Start building the query, eager-loading relationships for performance.
        $ordersQuery = Order::with(['customer', 'items.product'])->latest();

        // Apply search filter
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

        // Conditionally apply the status filter only if a valid status is present.
        $ordersQuery->when($currentStatus, function ($query, $status) {
            return $query->where('status', $status);
        });

        // Apply payment status filter
        if ($request->filled('payment_status')) {
            $ordersQuery->where('payment_status', $validated['payment_status']);
        }

        // Apply date range filters
        if ($request->filled('date_from')) {
            $ordersQuery->whereDate('created_at', '>=', $validated['date_from']);
        }

        if ($request->filled('date_to')) {
            $ordersQuery->whereDate('created_at', '<=', $validated['date_to']);
        }

        // Paginate the results and append the query string to maintain filters on pagination links.
        $orders = $ordersQuery->paginate(15)->withQueryString();

        // Get all possible statuses to build the filter UI in the view.
        $statuses = OrderStatusEnum::cases();

        // Calculate statistics for the dashboard
        $stats = $this->calculateStats();

        return view('orders.index', compact('orders', 'statuses', 'currentStatus', 'stats'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        
        // Get products with safe attribute access
        $products = Product::where('status', 'active')
                          ->orderBy('name')
                          ->get()
                          ->map(function($product) {
                              return [
                                  'id' => $product->id,
                                  'name' => $product->name,
                                  'reference' => $product->reference ?? $product->code ?? $product->sku ?? '',
                                  'price' => floatval($product->price ?? 0),
                                  'current_stock' => intval($product->quantity ?? 0),
                                  'reserved_stock' => intval($product->reserved_stock ?? 0),
                                  'available_stock' => intval($product->quantity ?? 0),
                                  'backorder_allowed' => boolval($product->backorder_allowed ?? false),
                                  'lead_time_days' => intval($product->lead_time_days ?? 3),
                                  'supplier_id' => $product->supplier_id ?? null,
                              ];
                          });

        // Shipping configuration
        $shippingConfig = [
            'standard_rate' => 2500,
            'free_shipping_threshold' => 50000,
            'tax_rate' => 19.25
        ];

        return view('orders.create', compact('customers', 'products', 'shippingConfig'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request) 
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'delivery_date' => 'nullable|date|after:today',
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

                // Calculate shipping and tax
                $shippingCost = $subtotal > 50000 ? 0 : 2500;
                $taxRate = config('app.tax_rate', 19.25);
                $taxAmount = $subtotal * ($taxRate / 100);
                $totalAmount = $subtotal + $shippingCost + $taxAmount;

                $order = Order::create([
                    'customer_id' => $validated['customer_id'],
                    'order_number' => $this->generateOrderNumber(),
                    'status' => OrderStatusEnum::PENDING->value,
                    'payment_status' => 'pending',
                    'payment_method' => 'invoice',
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
                    'delivery_date' => $validated['delivery_date'] ?? null,
                ]);

                foreach ($validated['order_items'] as $itemData) {
                    $product = Product::findOrFail($itemData['product_id']);
                    $quantityToReserve = $itemData['quantity'];

                    // Check stock availability
                    $availableStock = $product->quantity ?? 0;
                    $backorderAllowed = $product->backorder_allowed ?? false;

                    if ($availableStock < $quantityToReserve && !$backorderAllowed) {
                        throw new \Exception("Stock insuffisant pour le produit: {$product->name}");
                    }

                    $order->items()->create([
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['price'],
                        'total_price' => $itemData['price'] * $itemData['quantity'],
                    ]);

                    // Reserve stock (don't go below 0)
                    $stockToReserve = min($quantityToReserve, $availableStock);
                    if ($stockToReserve > 0) {
                        $product->decrement('quantity', $stockToReserve);
                    }
                }

                return $order;
            });

            // Return JSON response for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Commande créée avec succès!',
                    'redirect_url' => route('orders.show', $order->id)
                ]);
            }

            // Return redirect for regular form submission
            return redirect()->route('orders.show', $order->id)
                           ->with('success', 'Commande créée avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur création commande: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création de la commande: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Generate a unique order number
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'CMD';
        $year = date('Y');
        $month = date('m');
        
        // Find the last order number of the month
        $lastOrder = Order::where('order_number', 'like', "{$prefix}-{$year}{$month}%")
                          ->orderBy('order_number', 'desc')
                          ->first();

        if ($lastOrder) {
            // Extract sequential number and increment it
            $lastNumber = intval(substr($lastOrder->order_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . '-' . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Search for products for the order creation screen.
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
                      ->orWhere('sku', 'LIKE', "%{$query}%")
                      ->orWhere('barcode', 'LIKE', "%{$query}%");
                });
            }

            $results = $products
                ->where('status', 'active')
                ->limit(20)
                ->get(['id', 'name', 'code', 'sku', 'price', 'quantity'])
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->code ?? $product->sku ?? '',
                        'price' => (float) ($product->price ?? 0),
                        'quantity' => (int) ($product->quantity ?? 0),
                        'available' => (int) ($product->quantity ?? 0) > 0,
                    ];
                });
            
            return response()->json($results);
        } catch (\Exception $e) {
            Log::error('Erreur recherche produits: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    /**
     * Calculate order statistics
     */
    private function calculateStats(): array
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
                ->where('created_at', '<', $currentDate->copy()->subDays(7))
                ->count(),
        ];
    }

    /**
     * Show order details
     */
    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        
        return view('orders.show', compact('order'));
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
        $oldStatus = $order->status;
        $order->status = $request->status;
        $order->save();

        Log::info("Order status updated", [
            'order_id' => $order->id,
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut de commande mis à jour avec succès'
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
        
        if ($order->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Cette commande est déjà annulée'
            ]);
        }

        DB::transaction(function () use ($order, $request) {
            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $request->reason,
                'cancelled_at' => Carbon::now(),
            ]);

            // Restore stock quantities
            foreach ($order->items as $item) {
                $item->product->increment('quantity', $item->quantity);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Commande annulée avec succès'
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
                'message' => 'Seules les commandes annulées peuvent être supprimées'
            ], 400);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Commande supprimée avec succès'
        ]);
    }
}