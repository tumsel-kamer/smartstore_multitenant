<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rules\Enum;
use Carbon\Carbon;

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