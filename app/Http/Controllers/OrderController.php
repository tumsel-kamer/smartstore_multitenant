<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Enums\OrderStatusEnum;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    /**
     * Constructeur pour appliquer les middleware de permissions
     */
    public function __construct()
    {
        $this->middleware('permission:voir-commandes', ['only' => ['index', 'show']]);
        $this->middleware('permission:creer-commandes', ['only' => ['create', 'store']]);
        $this->middleware('permission:modifier-commandes', ['only' => ['edit', 'update', 'updateStatus', 'cancel']]);
        $this->middleware('permission:supprimer-commandes', ['only' => ['destroy']]);
    }

    /**
     * Affiche la liste des commandes.
     */
    public function index(): View
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle commande.
     */
    public function create(): View
    {
        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('customers'));
    }

    /**
     * Affiche les détails d'une commande.
     */
    public function show(Order $order): View
    {
        $order->load('customer', 'items.product');
        
        return view('orders.show', compact('order'));
    }

    /**
     * Affiche le formulaire d'édition d'une commande.
     */
    public function edit(Order $order): View|RedirectResponse
    {
        // Empêcher la modification des commandes déjà livrées ou annulées
        if (in_array($order->status, [OrderStatusEnum::DELIVERED, OrderStatusEnum::CANCELLED])) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Cette commande ne peut plus être modifiée.');
        }

        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();
        
        $order->load('items.product');
        
        return view('orders.edit', compact('order', 'customers'));
    }

    /**
     * Stocke une nouvelle commande dans la base de données.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'nullable|string|in:cash,card,transfer,mobile_money',
            'shipping_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            // Créer la commande avec les bons noms de colonnes
            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'status' => OrderStatusEnum::PENDING,
                'payment_status' => 'pending',
                'payment_method' => $validated['payment_method'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => 0,
                'tax_rate' => 0,
                'tax_amount' => 0,
                'shipping_cost' => 0,
                'total_amount' => 0,
            ]);
            // Note: order_number est généré automatiquement via boot()

            return redirect()
                ->route('orders.edit', $order)
                ->with('success', 'Commande créée avec succès ! Vous pouvez maintenant ajouter des produits.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande : ' . $e->getMessage());
        }
    }

    /**
     * Met à jour une commande existante.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        // Empêcher la modification des commandes déjà livrées ou annulées
        if (in_array($order->status, [OrderStatusEnum::DELIVERED, OrderStatusEnum::CANCELLED])) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Cette commande ne peut plus être modifiée.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'nullable|string|in:cash,card,transfer,mobile_money',
            'payment_status' => 'required|string|in:pending,partial,paid,refunded',
            'shipping_address' => 'nullable|string|max:500',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $order->update($validated);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande mise à jour avec succès !');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Met à jour le statut d'une commande.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        try {
            $order->update([
                'status' => OrderStatusEnum::from($validated['status']),
            ]);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Statut mis à jour avec succès !');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la mise à jour du statut : ' . $e->getMessage());
        }
    }

    /**
     * Annule une commande.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        // Empêcher l'annulation des commandes déjà livrées
        if ($order->status === OrderStatusEnum::DELIVERED) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Une commande livrée ne peut pas être annulée.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        try {
            $order->update([
                'status' => OrderStatusEnum::CANCELLED,
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancelled_at' => now(),
            ]);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande annulée avec succès.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de l\'annulation : ' . $e->getMessage());
        }
    }

    /**
     * Supprime une commande (soft delete).
     */
    public function destroy(Order $order): RedirectResponse
    {
        // Empêcher la suppression des commandes confirmées
        if (!in_array($order->status, [OrderStatusEnum::PENDING, OrderStatusEnum::CANCELLED])) {
            return redirect()
                ->route('orders.index')
                ->with('error', 'Seules les commandes en attente ou annulées peuvent être supprimées.');
        }

        try {
            $order->delete();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Commande supprimée avec succès !');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Recherche de produits pour l'ajout dans une commande (AJAX).
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('query');

        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->where('status', 'active')
            ->limit(10)
            ->get(['id', 'name', 'sku', 'selling_price', 'stock_quantity']);

        return response()->json($products);
    }
}