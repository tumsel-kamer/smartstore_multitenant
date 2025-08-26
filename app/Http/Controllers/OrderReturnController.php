<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class OrderReturnController extends Controller
{
    /**
     * Display a listing of all order returns (system-wide).
     * Matches GET /order.returns
     */
    public function indexAll(Request $request)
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

        // FIXED: Updated view path to match your file structure
        return view('orders.returns.index', compact('returns', 'stats'));
    }

    /**
     * Display a listing of returns for a specific order.
     * Matches GET /orders/{order}/returns
     */
    public function index(Request $request, Order $order)
    {
        $returns = $order->returns()->with(['product', 'processedBy'])->paginate(15);
        // FIXED: Updated view path - you might need to create this view or use the same one
        return view('orders.returns.index', compact('order', 'returns'));
    }

    /**
     * Display a listing of all pending order returns.
     * Matches GET /orders/returns/pending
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

        // FIXED: Updated view path - you might need to create this view
        return view('orders.returns.pending', compact('returns', 'stats'));
    }

    public function createGlobal(Request $request)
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

        // FIXED: Updated view path
        return view('orders.returns.create', compact('order', 'returns'));
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,export',
            'selected_returns' => 'required|string',
        ]);

        $returnIds = explode(',', $request->selected_returns);
        $returns = OrderReturn::whereIn('id', $returnIds)->get();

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

            case 'export':
                // Implement export logic
                return redirect()->back()->with('success', 'Export en cours...');
        }
    }

    public function create(Request $request)
    {
        return $this->createGlobal($request);
    }

    public function store(Request $request)
    {
        // Add your store logic here
        // This method was missing in your original controller
    }

    public function show(OrderReturn $return)
    {
        $return->load(['order', 'product', 'processedBy']);
        // FIXED: Updated view path
        return view('orders.returns.show', compact('return'));
    }

    public function showGlobal(OrderReturn $return)
    {
        $return->load(['order', 'product', 'processedBy']);
        return view('orders.returns.show', compact('return'));
    }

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

    public function updateStatusGlobal(Request $request, OrderReturn $return)
    {
        return $this->updateStatus($request, $return);
    }

    public function storeGlobal(Request $request)
    {
        return $this->store($request);
    }

    public function getReturnStatistics()
    {
        $stats = $this->getReturnStats();
        return response()->json($stats);
    }

    public function reports(Request $request)
    {
        // Analysis period (default: last 30 days)
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // General statistics
        $stats = [
            'total_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->count(),
            'pending_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                          ->where('status', 'pending')->count(),
            'completed_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                             ->where('status', 'completed')->count(),
            'rejected_returns' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                          ->where('status', 'rejected')->count(),
            'total_refund_amount' => $this->calculateTotalRefundAmount($startDate, $endDate),
            'total_items_returned' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                             ->where('status', 'completed')
                                             ->sum('quantity_returned'),
        ];

        // FIXED: Updated view path
        return view('orders.returns.reports', compact('stats', 'startDate', 'endDate'));
    }

    public function getOrderDetails($orderId)
    {
        try {
            $order = Order::with(['items.product', 'returns'])->findOrFail($orderId);
            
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

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Commande introuvable ou erreur lors du chargement.'
            ], 404);
        }
    }

    /**
     * Calculate total refund amount for completed returns within a date range
     */
    private function calculateTotalRefundAmount($startDate = null, $endDate = null)
    {
        $query = OrderReturn::with(['order.items'])
            ->where('status', 'completed');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $completedReturns = $query->get();
        
        $totalRefundAmount = 0;

        foreach ($completedReturns as $return) {
            // Find the corresponding order item to get the unit price
            $orderItem = $return->order->items->where('product_id', $return->product_id)->first();
            
            if ($orderItem) {
                $refundAmount = $return->quantity_returned * $orderItem->unit_price;
                $totalRefundAmount += $refundAmount;
            }
        }

        return $totalRefundAmount;
    }

    /**
     * Calculate refund amount for a specific return
     */
    private function calculateRefundAmountForReturn(OrderReturn $return)
    {
        $orderItem = $return->order->items->where('product_id', $return->product_id)->first();
        
        if (!$orderItem) {
            return 0;
        }

        return $return->quantity_returned * $orderItem->unit_price;
    }

    /**
     * Extract common statistics logic to avoid duplication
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