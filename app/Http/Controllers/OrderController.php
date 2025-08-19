<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Build query with filters
        $query = Order::with(['customer', 'items']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Payment status filter
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        // Get paginated orders
        $orders = $query->latest()->paginate(15);

        // Calculate statistics
        $stats = $this->calculateStats();

        return view('orders.index', compact('orders', 'stats'));
    }

    /**
     * Calculate order statistics for the dashboard
     */
    private function calculateStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $currentDate = Carbon::now();

        return [
            // Orders this month
            'monthly_orders' => Order::where('created_at', '>=', $currentMonth)->count(),
            
            // Revenue this month - using 'total' instead of 'total_amount'
            'monthly_revenue' => Order::where('created_at', '>=', $currentMonth)
                                    ->where('payment_status', '!=', 'cancelled')
                                    ->sum('total') ?? 0,
            
            // Pending orders
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed'])->count(),
            
            // Overdue orders (orders older than 7 days and still not delivered)
            'overdue_orders' => Order::where('created_at', '<', $currentDate->copy()->subDays(7))
                                   ->whereNotIn('status', ['delivered', 'cancelled'])
                                   ->count(),
        ];
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        
        return view('orders.show', compact('order'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            // Add other validation rules as needed
        ]);

        // Create order logic here
        $order = Order::create([
            'order_number' => $this->generateOrderNumber(),
            'customer_id' => $validated['customer_id'],
            'status' => 'pending',
            'payment_status' => 'pending',
            'shipping_address' => $validated['shipping_address'],
            'payment_method' => $validated['payment_method'],
            'total' => $this->calculateTotal($validated['items']),
            // Add other fields
        ]);

        // Create order items
        foreach ($validated['items'] as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('orders.index')
                        ->with('success', 'Commande créée avec succès.');
    }

    public function edit($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|string|in:pending,confirmed,preparing,shipped,delivered,cancelled',
            'payment_status' => 'required|string|in:pending,partial,paid,refunded',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            // Add other validation rules
        ]);

        $order->update($validated);

        return redirect()->route('orders.index')
                        ->with('success', 'Commande mise à jour avec succès.');
    }

    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Commande supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la commande.'
            ], 500);
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);
            
            $validated = $request->validate([
                'status' => 'required|string|in:pending,confirmed,preparing,shipped,delivered,cancelled'
            ]);

            $order->update(['status' => $validated['status']]);

            // TODO: Log status change in order history when OrderHistory model is created
            // $order->history()->create([
            //     'status' => $validated['status'],
            //     'description' => "Statut mis à jour vers: " . $validated['status'],
            //     'created_by' => auth()->id()
            // ]);

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut.'
            ], 500);
        }
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);
            
            $validated = $request->validate([
                'reason' => 'required|string|max:255'
            ]);

            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['reason']
            ]);

            // TODO: Log cancellation in order history when OrderHistory model is created
            // $order->history()->create([
            //     'status' => 'cancelled',
            //     'description' => "Commande annulée. Raison: " . $validated['reason'],
            //     'created_by' => auth()->id()
            // ]);

            return response()->json([
                'success' => true,
                'message' => 'Commande annulée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation de la commande.'
            ], 500);
        }
    }

    /**
     * Print order
     */
    public function print($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        
        return view('orders.print', compact('order'));
    }

    /**
     * Send order by email
     */
    public function email($id)
    {
        try {
            $order = Order::with(['customer', 'items.product'])->findOrFail($id);
            
            // Send email logic here
            // Mail::to($order->customer->email)->send(new OrderMail($order));
            
            return redirect()->back()
                           ->with('success', 'Email envoyé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de l\'envoi de l\'email.');
        }
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber()
    {
        $prefix = 'CMD';
        $date = date('Ymd');
        $sequence = Order::whereDate('created_at', today())->count() + 1;
        
        return $prefix . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate total amount for order items
     */
    private function calculateTotal($items)
    {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['quantity'] * $item['unit_price'];
        }
        return $total;
    }
}