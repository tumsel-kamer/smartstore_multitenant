<?php

namespace App\Http\Controllers;

use App\Models\OrderReturn;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderReturnController extends Controller // Fixed: extending Controller instead of ControllerDispatcher
{
    public function index(Request $request)
    {
        $query = OrderReturn::with(['order', 'product', 'processedBy']);

        // Optional filters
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

        // Add statistics for the view
        $stats = $this->getReturnStats();

        return view('order-returns.index', compact('returns', 'stats'));
    }

    public function indexAll(Request $request)
    {
        return $this->index($request);
    }

    public function pending(Request $request)
    {
        $query = OrderReturn::with(['order', 'product', 'processedBy'])
                          ->where('status', 'pending');

        // Optional filters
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

        return view('order-returns.pending', compact('returns', 'stats'));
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

        return view('order-returns.create', compact('order', 'returns'));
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
        return view('order-returns.show', compact('return'));
    }

    public function showGlobal(OrderReturn $return)
    {
        return $this->show($return);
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
            'total_refund_amount' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                             ->where('status', 'completed')
                                             ->sum('refund_amount'),
            'total_items_returned' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])
                                             ->where('status', 'completed')
                                             ->sum('quantity_returned'),
        ];

        return view('order-returns.reports', compact('stats', 'startDate', 'endDate'));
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
     * Extract common statistics logic to avoid duplication
     */
    private function getReturnStats(): array
    {
        return [
            'total_returns' => OrderReturn::count(),
            'pending_returns' => OrderReturn::where('status', 'pending')->count(),
            'completed_returns' => OrderReturn::where('status', 'completed')->count(),
            'rejected_returns' => OrderReturn::where('status', 'rejected')->count(),
            'total_refund_amount' => OrderReturn::where('status', 'completed')->sum('refund_amount'),
            'returns_this_month' => OrderReturn::whereMonth('created_at', now()->month)
                                            ->whereYear('created_at', now()->year)
                                            ->count(),
        ];
    }
}