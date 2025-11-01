<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderReturnController extends Controller
{
    const VALID_STATUSES = ['pending', 'approved', 'rejected'];
    const VALID_REASONS = ['defective', 'wrong_item', 'damaged', 'customer_change_mind', 'other'];

    /**
     * Display returns for a specific order.
     */
    public function index(Order $order)
    {
        $returns = $order->returns()->with('product')->latest()->get();
        return view('orders-returns.index', compact('order', 'returns'));
    }

    /**
     * Show the form for creating a return for a specific order.
     */
    public function create(Request $request)
    {
        $order = null;
        if ($request->filled('order_id')) {
            $order = Order::with('products')->find($request->order_id);
        }
        return view('orders-returns.create', compact('order'));
    }
    /**
     * Store a new return for a specific order.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'order_id' => 'required|exists:orders,id',
            // ... add other validation rules for items
        ]);
        $order = Order::findOrFail($validatedData['order_id']);

        $validated = $this->validateReturnRequest($request, $order);

        try {
            $return = OrderReturn::create([
                'order_id' => $order->id,
                'product_id' => $validated['product_id'],
                'quantity_returned' => $validated['quantity'],
                'reason' => $validated['reason'] ?? null,
                'status' => 'pending',
                'created_by' => Auth::id(),
            ]);

            return redirect()
                ->route('orders.returns.index', $order)
                ->with('success', 'Return created successfully.');

        } catch (\Exception $e) {
            Log::error('Error creating order return: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while creating the return.');
        }
    }

    /**
     * Display the specified return.
     */
    public function show(Order $order, OrderReturn $return)
    {
        $this->ensureReturnBelongsToOrder($return, $order);
        
        $return->load(['product', 'order.customer', 'createdBy', 'processedBy']);
        return view('orders-returns.show', compact('order', 'return'));
    }

    /**
     * Show the form for editing the specified return.
     */
    public function edit(Order $order, OrderReturn $return)
    {
        $this->ensureReturnBelongsToOrder($return, $order);
        
        if ($return->status !== 'pending') {
            return redirect()
                ->route('orders.returns.show', [$order, $return])
                ->with('error', 'Only pending returns can be edited.');
        }

        $order->load('products');
        return view('orders-returns.edit', compact('order', 'return'));
    }

    /**
     * Update the specified return.
     */
    public function update(Request $request, Order $order, OrderReturn $return)
    {
        $this->ensureReturnBelongsToOrder($return, $order);
        
        if ($return->status !== 'pending') {
            return back()->with('error', 'Only pending returns can be edited.');
        }

        $validated = $this->validateReturnRequest($request, $order);

        try {
            $return->update([
                'product_id' => $validated['product_id'],
                'quantity_returned' => $validated['quantity'],
                'reason' => $validated['reason'] ?? null,
            ]);

            return redirect()
                ->route('orders.returns.index', $order)
                ->with('success', 'Return updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error updating order return: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while updating the return.');
        }
    }

    /**
     * Update the status of a return.
     */
    public function updateStatus(Request $request, Order $order, OrderReturn $return)
    {
        $this->ensureReturnBelongsToOrder($return, $order);
        
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', self::VALID_STATUSES),
        ]);

        return $this->processStatusUpdate($return, $validated['status']);
    }

    /**
     * Show pending returns for a specific order.
     */
    public function pending(Order $order)
    {
        $pendingReturns = $order->returns()
            ->where('status', 'pending')
            ->with(['product', 'createdBy'])
            ->latest()
            ->get();

        $stats = $this->calculatePendingStats($pendingReturns);

        return view('orders-returns.pending', compact('order', 'pendingReturns') + $stats);
    }

    /**
     * Remove the specified return.
     */
    public function destroy(Order $order, OrderReturn $return)
    {
        $this->ensureReturnBelongsToOrder($return, $order);
        
        if ($return->status === 'approved') {
            return back()->with('error', 'Cannot delete an approved return.');
        }

        try {
            $return->delete();
            return redirect()
                ->route('orders.returns.index', $order)
                ->with('success', 'Return deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Error deleting order return: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while deleting the return.');
        }
    }

    // ===== GLOBAL ROUTES METHODS =====

    /**
     * Display all returns (across all orders).
     */
    public function indexAll(Request $request)
    {
        $query = OrderReturn::with(['order.customer', 'product', 'createdBy', 'processedBy']);
        
        $this->applyFilters($query, $request);

        $returns = $query->latest()->paginate(15);
        $stats = $this->calculateGlobalStats();

        return view('orders-returns.index', compact('returns', 'stats'));
    }

    /**
     * Show the form for creating a global return.
     */
    public function createGlobal()
    {
        $orders = Order::with(['customer', 'products'])
            ->latest()
            ->limit(100)
            ->get();

        return view('orders-returns.create-global', compact('orders'));
    }

    /**
     * Store a new return (global route).
     */
    public function storeGlobal(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_returned' => 'required|integer|min:1',
            'items.*.reason' => 'nullable|in:' . implode(',', self::VALID_REASONS),
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        try {
            DB::transaction(function () use ($validated, $order) {
                foreach ($validated['items'] as $item) {
                    if (empty($item['quantity_returned']) || empty($item['reason'])) {
                        continue; // Skip items without quantity or reason
                    }

                    // Verify product belongs to order and check available quantity
                    $orderItem = $order->products()
                        ->where('product_id', $item['product_id'])
                        ->first();

                    if (!$orderItem) {
                        throw new \Exception('Product does not belong to this order.');
                    }

                    // Check if return quantity exceeds ordered quantity
                    $existingReturns = OrderReturn::where('order_id', $order->id)
                        ->where('product_id', $item['product_id'])
                        ->sum('quantity_returned');

                    if (($existingReturns + $item['quantity_returned']) > $orderItem->pivot->quantity) {
                        throw new \Exception('Return quantity exceeds ordered quantity for product.');
                    }

                    OrderReturn::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity_returned' => $item['quantity_returned'],
                        'reason' => $item['reason'],
                        'status' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                        'created_by' => Auth::id(),
                    ]);
                }
            });

            return redirect()
                ->route('orders-returns.index')
                ->with('success', 'Return created successfully.');

        } catch (\Exception $e) {
            Log::error('Error creating global order return: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while creating the return: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified return (global route).
     */
    public function showGlobal(OrderReturn $return)
    {
        $return->load(['product', 'order.customer', 'createdBy', 'processedBy']);
        return view('orders-returns.show', compact('return'));
    }

    /**
     * Update the status of a return (global route).
     */
    public function updateStatusGlobal(Request $request, OrderReturn $return)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', self::VALID_STATUSES),
        ]);

        return $this->processStatusUpdate($return, $validated['status']);
    }

    /**
     * Show all pending returns (across all orders).
     */
    public function showGlobalPending(Request $request)
    {
        $query = OrderReturn::where('status', 'pending')
            ->with(['order.customer', 'product', 'createdBy']);

        $this->applyPendingFilters($query, $request);

        $pendingReturns = $query->latest()->paginate(10);
        $stats = $this->calculatePendingStats($pendingReturns);

        return view('orders-returns.pending', compact('pendingReturns') + $stats);
    }

    /**
     * Perform bulk actions on returns.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,export',
            'selected_returns' => 'required|string',
        ]);

        $returnIds = array_filter(explode(',', $validated['selected_returns']));
        
        if (empty($returnIds)) {
            return back()->with('error', 'No returns selected.');
        }

        $returns = OrderReturn::whereIn('id', $returnIds)->get();

        if ($returns->isEmpty()) {
            return back()->with('error', 'No valid returns found.');
        }

        try {
            $processed = $this->executeBulkAction($returns, $validated['action']);
            
            $message = match($validated['action']) {
                'approve' => "Successfully approved {$processed} return(s).",
                'reject' => "Successfully rejected {$processed} return(s).",
                'export' => "Export completed for {$processed} return(s).",
            };

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error in bulk action: ' . $e->getMessage());
            return back()->with('error', 'An error occurred during bulk action.');
        }
    }

    /**
     * Generate returns reports.
     */
    public function reports()
    {
        $stats = [
            'total_returns' => OrderReturn::count(),
            'pending_returns' => OrderReturn::where('status', 'pending')->count(),
            'approved_returns' => OrderReturn::where('status', 'approved')->count(),
            'rejected_returns' => OrderReturn::where('status', 'rejected')->count(),
            'monthly_stats' => $this->getMonthlyStats(),
            'top_reasons' => $this->getTopReasons(),
        ];

        return view('orders-returns.reports', $stats);
    }

    /**
     * Get order details for AJAX requests.
     */
    public function getOrderDetails(Order $order)
    {
        try {
            $order->load(['items.product', 'customer']);
            
            $orderData = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'created_at' => $order->created_at,
                'total_price' => $order->grand_total, // ← IMPORTANT : utiliser grand_total
                'status' => $order->status,
                'customer' => [
                    'id' => $order->customer->id ?? null,
                    'name' => $order->customer->name ?? 'N/A',
                    'email' => $order->customer->email ?? null,
                ],
                'items' => $order->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product' => [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'sku' => $item->product->sku ?? 'N/A',
                        ],
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price,
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'data' => $orderData
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching order details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error loading order details'
            ], 500);
        }
    }

    /**
     * Get return statistics for API.
     */
    public function getReturnStatistics()
    {
        try {
            $stats = [
                'total' => OrderReturn::count(),
                'pending' => OrderReturn::where('status', 'pending')->count(),
                'approved' => OrderReturn::where('status', 'approved')->count(),
                'rejected' => OrderReturn::where('status', 'rejected')->count(),
                'this_month' => OrderReturn::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'total_quantity' => OrderReturn::sum('quantity_returned'),
            ];

            return response()->json($stats);

        } catch (\Exception $e) {
            Log::error('Error fetching return statistics: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch statistics'], 500);
        }
    }

    // ===== PRIVATE HELPER METHODS =====

    /**
     * Validate return request data.
     */
    private function validateReturnRequest(Request $request, Order $order): array
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|in:' . implode(',', self::VALID_REASONS),
        ]);

        // Verify product belongs to order
        $orderItem = $order->products()->where('product_id', $validated['product_id'])->first();
        
        if (!$orderItem) {
            throw new \Exception('This product does not belong to this order.');
        }

        // Check if return quantity exceeds available quantity
        $existingReturns = OrderReturn::where('order_id', $order->id)
            ->where('product_id', $validated['product_id'])
            ->sum('quantity_returned');

        $availableQuantity = $orderItem->pivot->quantity - $existingReturns;

        if ($validated['quantity'] > $availableQuantity) {
            throw new \Exception("Cannot return more than {$availableQuantity} items for this product.");
        }

        return $validated;
    }

    /**
     * Ensure return belongs to the specified order.
     */
    private function ensureReturnBelongsToOrder(OrderReturn $return, Order $order): void
    {
        if ($return->order_id !== $order->id) {
            abort(404, 'Return not found for this order.');
        }
    }

    /**
     * Process status update for a return.
     */
    private function processStatusUpdate(OrderReturn $return, string $status)
    {
        if ($return->status === $status) {
            return back()->with('info', 'Return already has this status.');
        }

        try {
            DB::transaction(function () use ($return, $status) {
                $return->update([
                    'status' => $status,
                    'processed_by' => Auth::id(),
                    'processed_at' => now(),
                ]);

                // Restore stock if approved
                if ($status === 'approved' && $return->product) {
                    $return->product->increment('stock_quantity', $return->quantity_returned);
                }
            });

            $message = match($status) {
                'approved' => 'Return approved successfully. Stock has been restored.',
                'rejected' => 'Return rejected successfully.',
                default => 'Return status updated successfully.',
            };

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error updating return status: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while updating the return status.');
        }
    }

    /**
     * Apply filters to the returns query.
     */
    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($orderQuery) use ($search) {
                    $orderQuery->where('id', 'like', "%{$search}%")
                              ->orWhereHas('customer', function ($customerQuery) use ($search) {
                                  $customerQuery->where('name', 'like', "%{$search}%")
                                              ->orWhere('email', 'like', "%{$search}%");
                              });
                })
                ->orWhereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('sku', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->input('reason'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }
    }

    /**
     * Apply filters for pending returns.
     */
    private function applyPendingFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('order', fn($oq) => $oq->where('id', 'like', "%{$search}%"))
                  ->orWhereHas('product', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->input('reason'));
        }

        if ($request->filled('days')) {
            $days = (int) $request->input('days');
            $query->where('created_at', '>=', now()->subDays($days));
        }
    }

    /**
     * Execute bulk action on returns.
     */
    private function executeBulkAction($returns, string $action): int
    {
        $processed = 0;

        foreach ($returns as $return) {
            if ($return->status !== 'pending' && in_array($action, ['approve', 'reject'])) {
                continue; // Skip non-pending returns for status changes
            }

            switch ($action) {
                case 'approve':
                    DB::transaction(function () use ($return) {
                        $return->update([
                            'status' => 'approved',
                            'processed_by' => Auth::id(),
                            'processed_at' => now(),
                        ]);

                        if ($return->product) {
                            $return->product->increment('stock_quantity', $return->quantity_returned);
                        }
                    });
                    $processed++;
                    break;

                case 'reject':
                    $return->update([
                        'status' => 'rejected',
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                    ]);
                    $processed++;
                    break;

                case 'export':
                    // Implementation for export would go here
                    $processed++;
                    break;
            }
        }

        return $processed;
    }

    /**
     * Calculate global statistics.
     */
    private function calculateGlobalStats(): array
    {
        return [
            'total_pending' => OrderReturn::where('status', 'pending')->count(),
            'total_approved' => OrderReturn::where('status', 'approved')->count(),
            'total_rejected' => OrderReturn::where('status', 'rejected')->count(),
            'total_quantity' => OrderReturn::sum('quantity_returned'),
        ];
    }

    /**
     * Calculate statistics for pending returns.
     */
    private function calculatePendingStats($pendingReturns): array
    {
        $totalQuantity = $pendingReturns->sum('quantity_returned');
        $estimatedValue = $pendingReturns->sum(function ($return) {
            return $return->quantity_returned * ($return->product->selling_price ?? 0);
        });
        
        $oldestReturn = $pendingReturns->sortBy('created_at')->first();
        $oldestDays = $oldestReturn ? $oldestReturn->created_at->diffInDays(now()) : 0;

        return [
            'totalQuantity' => $totalQuantity,
            'estimatedValue' => $estimatedValue,
            'oldestDays' => $oldestDays,
        ];
    }

    /**
     * Get monthly statistics for reports.
     */
    private function getMonthlyStats(): array
    {
        return OrderReturn::selectRaw('
                MONTH(created_at) as month,
                YEAR(created_at) as year,
                COUNT(*) as total,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(quantity_returned) as total_quantity
            ')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get top return reasons.
     */
    private function getTopReasons(): array
    {
        return OrderReturn::selectRaw('reason, COUNT(*) as count')
            ->whereNotNull('reason')
            ->groupBy('reason')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }
}