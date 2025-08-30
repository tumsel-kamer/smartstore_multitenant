<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderReturnController extends Controller
{
    /**
     * Affiche la liste des retours pour un ordre spécifique.
     */
    public function index(Order $order)
    {
        $returns = $order->returns()->with('product')->get();
        return view('orders-returns.index', compact('order', 'returns'));
    }

    /**
     * Affiche le formulaire de création d'un retour.
     */
    public function create(Order $order)
    {
        // Récupérer les produits de la commande via la table pivot
        $order->load('products');
        return view('orders-returns.create', compact('order'));
    }

    /**
     * Enregistre un nouveau retour pour l'ordre.
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:500',
        ]);

        // Vérifier que le produit appartient bien à cette commande
        if (!$order->products()->where('product_id', $validated['product_id'])->exists()) {
            return back()->withErrors(['product_id' => 'Ce produit n\'appartient pas à cette commande.']);
        }

        $returnData = [
            'order_id' => $order->id,
            'product_id' => $validated['product_id'],
            'quantity_returned' => $validated['quantity'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ];

        OrderReturn::create($returnData);

        return redirect()->route('orders.returns.index', $order)
                         ->with('success', 'Retour ajouté avec succès.');
    }

    /**
     * Affiche les détails d'un retour spécifique.
     */
    public function show(Order $order, OrderReturn $return)
    {
        // Vérifier que le retour appartient bien à cette commande
        if ($return->order_id !== $order->id) {
            abort(404);
        }

        $return->load(['product', 'order', 'createdBy', 'processedBy']);
        return view('orders-returns.show', compact('order', 'return'));
    }

    /**
     * Affiche le formulaire pour éditer un retour.
     */
    public function edit(Order $order, OrderReturn $return)
    {
        // Vérifier que le retour appartient bien à cette commande
        if ($return->order_id !== $order->id) {
            abort(404);
        }

        $order->load('products');
        return view('orders-returns.edit', compact('order', 'return'));
    }

    /**
     * Met à jour un retour existant.
     */
    public function update(Request $request, Order $order, OrderReturn $return)
    {
        // Vérifier que le retour appartient bien à cette commande
        if ($return->order_id !== $order->id) {
            abort(404);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:500',
        ]);

        // Vérifier que le produit appartient bien à cette commande
        if (!$order->products()->where('product_id', $validated['product_id'])->exists()) {
            return back()->withErrors(['product_id' => 'Ce produit n\'appartient pas à cette commande.']);
        }

        $updateData = [
            'product_id' => $validated['product_id'],
            'quantity_returned' => $validated['quantity'],
            'reason' => $validated['reason'] ?? null,
        ];

        $return->update($updateData);

        return redirect()->route('orders.returns.index', $order)
                         ->with('success', 'Retour mis à jour avec succès.');
    }

    /**
     * Met à jour le statut d'un retour.
     */
    public function updateStatus(Request $request, Order $order, OrderReturn $return)
    {
        // Vérifier que le retour appartient bien à cette commande
        if ($return->order_id !== $order->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $return->status = $validated['status'];
        $return->processed_by = Auth::id();
        $return->processed_at = now();
        $return->save();

        // Si approuvé, restaurer le stock
        if ($validated['status'] === 'approved' && $return->product) {
            $return->product->increment('stock', $return->quantity_returned);
        }

        $message = $validated['status'] === 'approved' ? 'Retour approuvé avec succès.' : 'Retour rejeté avec succès.';
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Affiche les retours en attente pour un ordre spécifique.
     */
    public function pending(Order $order)
    {
        $pendingReturns = $order->returns()->where('status', 'pending')->with('product')->get();
        return view('orders-returns.pending', compact('order', 'pendingReturns'));
    }

    /**
     * Supprime un retour.
     */
    public function destroy(Order $order, OrderReturn $return)
    {
        // Vérifier que le retour appartient bien à cette commande
        if ($return->order_id !== $order->id) {
            abort(404);
        }

        $return->delete();

        return redirect()->route('orders.returns.index', $order)
                         ->with('success', 'Retour supprimé avec succès.');
    }

    // ===== MÉTHODES POUR LES ROUTES GLOBALES =====

    /**
     * Affiche tous les retours (toutes commandes confondues).
     */
    public function indexAll(Request $request)
    {
        // Construire la query de base
        $query = OrderReturn::with(['order.customer', 'product', 'createdBy', 'processedBy']);

        // Appliquer les filtres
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

        // Récupérer les retours avec pagination
        $returns = $query->orderBy('created_at', 'desc')->paginate(15);

        // Calculer les statistiques requises par la vue
        $stats = [
            'total_pending' => OrderReturn::where('status', 'pending')->count(),
            'total_approved' => OrderReturn::where('status', 'approved')->count(),
            'total_rejected' => OrderReturn::where('status', 'rejected')->count(),
            'total_quantity' => OrderReturn::sum('quantity_returned'),
        ];

        return view('orders-returns.index-all', compact('returns', 'stats'));
    }

    /**
     * Affiche le formulaire de création d'un retour global.
     */
    public function createGlobal()
    {
        $orders = Order::with('products')->orderBy('created_at', 'desc')->get();
        return view('orders-returns.create_global', compact('orders'));
    }

    /**
     * Enregistre un nouveau retour (route globale).
     */
    public function storeGlobal(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:500',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Vérifier que le produit appartient bien à cette commande
        if (!$order->products()->where('product_id', $validated['product_id'])->exists()) {
            return back()->withErrors(['product_id' => 'Ce produit n\'appartient pas à cette commande.']);
        }

        $returnData = [
            'order_id' => $validated['order_id'],
            'product_id' => $validated['product_id'],
            'quantity_returned' => $validated['quantity'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ];

        OrderReturn::create($returnData);

        return redirect()->route('orders-returns.index')
                         ->with('success', 'Retour créé avec succès.');
    }

    /**
     * Affiche les détails d'un retour (route globale).
     */
    public function showGlobal(OrderReturn $return)
    {
        $return->load(['product', 'order', 'createdBy', 'processedBy']);
        $order = $return->order; // Pour la compatibilité avec la vue show
        return view('orders-returns.show', compact('order', 'return'));
    }

    /**
     * Met à jour le statut d'un retour (route globale).
     */
    public function updateStatusGlobal(Request $request, OrderReturn $return)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $return->status = $validated['status'];
        $return->processed_by = Auth::id();
        $return->processed_at = now();
        $return->save();

        // Si approuvé, restaurer le stock
        if ($validated['status'] === 'approved' && $return->product) {
            $return->product->increment('stock', $return->quantity_returned);
        }

        $message = $validated['status'] === 'approved' ? 'Retour approuvé avec succès.' : 'Retour rejeté avec succès.';
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Affiche tous les retours en attente (toutes commandes confondues).
     */
    public function showGlobalPending()
    {
        $pendingReturns = OrderReturn::where('status', 'pending')
                                   ->with(['order', 'product'])
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        return view('orders-returns.global_pending', compact('pendingReturns'));
    }

    /**
     * Actions en lot sur les retours.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'return_ids' => 'required|array',
            'return_ids.*' => 'exists:order_returns,id',
        ]);

        $returns = OrderReturn::whereIn('id', $validated['return_ids'])->get();

        foreach ($returns as $return) {
            switch ($validated['action']) {
                case 'approve':
                    $return->update([
                        'status' => 'approved',
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                    ]);
                    // Restaurer le stock
                    if ($return->product) {
                        $return->product->increment('stock', $return->quantity_returned);
                    }
                    break;

                case 'reject':
                    $return->update([
                        'status' => 'rejected',
                        'processed_by' => Auth::id(),
                        'processed_at' => now(),
                    ]);
                    break;

                case 'delete':
                    $return->delete();
                    break;
            }
        }

        $message = match($validated['action']) {
            'approve' => 'Retours approuvés avec succès.',
            'reject' => 'Retours rejetés avec succès.',
            'delete' => 'Retours supprimés avec succès.',
        };

        return redirect()->back()->with('success', $message);
    }

    /**
     * Rapports des retours.
     */
    public function reports()
    {
        $totalReturns = OrderReturn::count();
        $pendingReturns = OrderReturn::where('status', 'pending')->count();
        $approvedReturns = OrderReturn::where('status', 'approved')->count();
        $rejectedReturns = OrderReturn::where('status', 'rejected')->count();

        return view('orders-returns.reports', compact(
            'totalReturns',
            'pendingReturns', 
            'approvedReturns',
            'rejectedReturns'
        ));
    }

    /**
     * Obtient les détails d'une commande (pour AJAX).
     */
    public function getOrderDetails(Order $order)
    {
        $order->load('products');
        
        return response()->json([
            'success' => true,
            'order' => $order,
            'products' => $order->products
        ]);
    }

    /**
     * Statistiques des retours (API).
     */
    public function getReturnStatistics()
    {
        $stats = [
            'total' => OrderReturn::count(),
            'pending' => OrderReturn::where('status', 'pending')->count(),
            'approved' => OrderReturn::where('status', 'approved')->count(),
            'rejected' => OrderReturn::where('status', 'rejected')->count(),
            'this_month' => OrderReturn::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json($stats);
    }
}