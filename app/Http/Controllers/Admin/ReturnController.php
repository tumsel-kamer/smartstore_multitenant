<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    /**
     * Display a listing of all order returns.
     */
    public function index(Request $request)
    {
        $query = OrderReturn::with(['order', 'product', 'processedBy']);

        // Filtering logic
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $returns = $query->orderBy('created_at', 'desc')->paginate(20);
        $stats = $this->getReturnStats();

        return view('orders.returns.index', compact('returns', 'stats'));
    }

    /**
     * Display a listing of all pending order returns.
     */
    public function pending(Request $request)
    {
        $query = OrderReturn::with(['order', 'product', 'processedBy'])
                          ->where('status', 'pending');

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $returns = $query->orderBy('created_at', 'desc')->paginate(20);
        $stats = $this->getReturnStats();

        return view('orders.returns.pending', compact('returns', 'stats'));
    }

    /**
     * Show the form for creating a new return.
     * If an order_id is provided, it loads the order details.
     */
    public function create(Request $request)
    {
        $order = null;
        $returns = collect();
        
        if ($request->filled('order_id')) {
            try {
                $order = Order::with(['items.product', 'returns.product'])->findOrFail($request->order_id);
                $returns = $order->returns;
            } catch (\Exception $e) {
                return back()->withErrors(['order_id' => 'Commande introuvable avec l\'ID fourni.']);
            }
        }

        return view('orders.returns.create', compact('order', 'returns'));
    }

    /**
     * Store a newly created return in storage.
     */
    public function store(Request $request)
    {
        // IMPORTANT: Add robust server-side validation here.
        // This is a placeholder. See the prompt suggestion for help implementing this.
        return redirect()->route('returns.index')->with('success', 'Retour créé avec succès.');
    }

    /**
     * Display the specified return.
     */
    public function show(OrderReturn $return)
    {
        $return->load(['order', 'product', 'processedBy']);
        return view('orders.returns.show', compact('return'));
    }

    /**
     * Update the status of a specific return via AJAX.
     */
    public function updateStatus(Request $request, OrderReturn $return)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $return->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut du retour mis à jour avec succès.'
        ]);
    }

    /**
     * Handle bulk actions on returns.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'return_ids' => 'required|array',
            'return_ids.*' => 'exists:order_returns,id',
        ]);

        $returns = OrderReturn::whereIn('id', $request->return_ids)->get();

        switch ($request->action) {
            case 'approve':
                $returns->each(function ($return) {
                    $return->update([
                        'status' => 'approved',
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                    ]);
                });
                return redirect()->back()->with('success', count($returns) . ' retour(s) approuvé(s).');

            case 'reject':
                $returns->each(function ($return) {
                    $return->update([
                        'status' => 'rejected',
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                    ]);
                });
                return redirect()->back()->with('success', count($returns) . ' retour(s) rejeté(s).');
        }

        return redirect()->back()->withErrors(['action' => 'Action non valide.']);
    }

    /**
     * Display reports and statistics.
     */
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $stats = [
            'total_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->count(),
            'pending_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count(),
            'completed_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->where('status', 'completed')->count(),
            'rejected_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->where('status', 'rejected')->count(),
            'total_refund_amount' => $this->calculateTotalRefundAmount($startDate, $endDate),
            'total_items_returned' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->where('status', 'completed')->sum('quantity_returned'),
        ];

        return view('orders.returns.reports', compact('stats', 'startDate', 'endDate'));
    }

    /**
     * Get statistics for AJAX calls.
     */
    public function statistics()
    {
        return response()->json($this->getReturnStats());
    }

    /**
     * Get order details for the return creation form (AJAX).
     */
    public function getOrderDetails(Order $order)
    {
        $order->load(['items.product', 'returns']);
        
        $items = $order->items->map(function ($item) use ($order) {
            $alreadyReturned = $order->returns()
                ->where('order_item_id', $item->id)
                ->where('status', '!=', 'rejected')
                ->sum('quantity_returned');
                
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_sku' => $item->product->sku ?? '',
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'already_returned' => $alreadyReturned,
                'available_for_return' => max(0, $item->quantity - $alreadyReturned)
            ];
        });

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'total_amount' => $order->total_amount,
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'customer_name' => $order->customer->name ?? 'Client anonyme'
            ],
            'items' => $items
        ]);
    }

    /**
     * Calculate total refund amount for completed returns within a date range.
     */
    private function calculateTotalRefundAmount($startDate = null, $endDate = null)
    {
        $query = OrderReturn::with(['order.items'])->where('status', 'completed');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $completedReturns = $query->get();
        $totalRefundAmount = 0;

        foreach ($completedReturns as $return) {
            $orderItem = $return->order->items->where('product_id', $return->product_id)->first();
            if ($orderItem) {
                $totalRefundAmount += $return->quantity_returned * $orderItem->unit_price;
            }
        }
        return $totalRefundAmount;
    }

    /**
     * Extract common statistics logic.
     */
    private function getReturnStats(): array
    {
        return [
            'total_returns' => OrderReturn::count(),
            'pending_returns' => OrderReturn::where('status', 'pending')->count(),
            'completed_returns' => OrderReturn::where('status', 'completed')->count(),
            'rejected_returns' => OrderReturn::where('status', 'rejected')->count(),
            'total_refund_amount' => $this->calculateTotalRefundAmount(),
            'returns_this_month' => OrderReturn::whereMonth('created_at', now()->month)
                                            ->whereYear('created_at', now()->year)
                                            ->count(),
        ];
    }
}
