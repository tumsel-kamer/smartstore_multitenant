<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Enums\OrderStatusEnum;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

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
        try {
            $orders = Order::with('customer')
                ->latest()
                ->paginate(15);

            return view('orders.index', compact('orders'));
            
        } catch (\Exception $e) {
            Log::error('OrderController@index: ' . $e->getMessage());
            
            return back()->with('error', 'Erreur lors du chargement des commandes: ' . $e->getMessage());
        }
    }

    /**
     * Affiche le formulaire de création d'une nouvelle commande.
     */
    public function create(): View|RedirectResponse
    {
        try {
            Log::info('OrderController@create: Début');
            
            // Récupérer les clients actifs
            $customers = Customer::where('status', 'active')
                ->orderBy('name')
                ->get();
            
            Log::info('OrderController@create: Clients trouvés: ' . $customers->count());
            
            // Vérifier s'il y a au moins un client
            if ($customers->isEmpty()) {
                Log::warning('OrderController@create: Aucun client actif');
                
                return redirect()
                    ->route('customers.create')
                    ->with('warning', 'Veuillez d\'abord créer au moins un client actif avant de créer une commande.');
            }
            
            // Vérifier si la vue existe
            if (!view()->exists('orders.create')) {
                Log::error('OrderController@create: Vue orders.create introuvable');
                
                return redirect()
                    ->route('dashboard')
                    ->with('error', 'La vue de création de commande est manquante. Contactez l\'administrateur.');
            }
            
            Log::info('OrderController@create: Rendu de la vue');

            return view('orders.create', compact('customers'));
            
        } catch (\Exception $e) {
            Log::error('OrderController@create: Erreur - ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
            
            return redirect()
                ->route('dashboard')
                ->with('error', 'Impossible de créer une commande: ' . $e->getMessage());
        }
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
            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);

            // Create order with correct column names
            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'order_number' => $orderNumber,
                'status' => OrderStatusEnum::PENDING,
                'payment_status' => 'pending',
                'payment_method' => $validated['payment_method'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'total_amount' => 0,        // Will be calculated from items
                'tax_amount' => 0,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'grand_total' => 0,         // Will be calculated
                'order_date' => now(),
            ]);

            Log::info('Commande créée: ' . $order->order_number);

            return redirect()
                ->route('orders.edit', $order)
                ->with('success', 'Commande créée avec succès ! Vous pouvez maintenant ajouter des produits.');
                
        } catch (\Exception $e) {
            Log::error('OrderController@store: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande : ' . $e->getMessage());
        }
    }

    /**
    * Ajoute un produit à une commande existante.
    */
    public function addToOrder(Request $request, Order $order): RedirectResponse
    {
        // Empêcher l'ajout de produits aux commandes déjà livrées ou annulées
        if (in_array($order->status, [OrderStatusEnum::DELIVERED, OrderStatusEnum::CANCELLED])) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Impossible d\'ajouter des produits à cette commande.');
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            // Utiliser la méthode factory pour la création automatique
            $orderItem = \App\Models\OrderItem::createWithAutoPrice([
                'order_id' => $order->id,
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);

            // Recalculer les totaux de la commande
            $this->calculateOrderTotals($order);

            Log::info('Produit ajouté à la commande: ' . $order->order_number . ', Produit ID: ' . $validated['product_id']);

            return redirect()
                ->route('orders.edit', $order)
                ->with('success', 'Produit ajouté avec succès !');

        } catch (\Exception $e) {
            Log::error('OrderController@addToOrder: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'ajout du produit : ' . $e->getMessage());
        }
    }

    /**
     * Recalcule les totaux d'une commande.
     */
    private function recalculateOrderTotals(Order $order): void
    {
        try {
            Log::info('Starting recalculateOrderTotals for order: ' . $order->order_number);

            // Recharger les items avec les prix
            $order->load('items');
            
            // Calculer le total (subtotal dans votre structure)
            $totalAmount = $order->items->sum('total_price');
            
            Log::info('Subtotal calculated: ' . $totalAmount);
            
            // Calculer la taxe (19.25%)
            $taxRate = 19.25;
            $taxAmount = ($totalAmount * $taxRate) / 100;
            
            // CALCUL DES FRAIS DE LIVRAISON
            $shippingAmount = 0;
            $freeShippingThreshold = 100000;
            
            if ($totalAmount >= $freeShippingThreshold) {
                $shippingAmount = 0;
                Log::info('Free shipping applied - order above threshold');
            } else {
                $defaultShippingCost = 5000;
                $shippingAmount = $defaultShippingCost;
                
                if ($order->shipping_address) {
                    $lowerAddress = strtolower($order->shipping_address);
                    
                    if (str_contains($lowerAddress, 'yaoundé')) {
                        $shippingAmount = 3000;
                        Log::info('Yaoundé shipping: 3000 FCFA');
                    } elseif (str_contains($lowerAddress, 'douala')) {
                        $shippingAmount = 4000; 
                        Log::info('Douala shipping: 4000 FCFA');
                    } else {
                        Log::info('Default shipping: 5000 FCFA');
                    }
                }
            }
            
            Log::info('Shipping cost determined: ' . $shippingAmount);
            
            // Récupérer les remises existantes ou utiliser 0
            $discountAmount = $order->discount_amount ?? 0;
            
            // Calculer le grand total (total général)
            $grandTotal = $totalAmount + $taxAmount + $shippingAmount - $discountAmount;
            
            Log::info('Final calculation - Subtotal: ' . $totalAmount . ', Tax: ' . $taxAmount . ', Shipping: ' . $shippingAmount . ', Grand Total: ' . $grandTotal);
            
            // Mettre à jour la commande
            $order->update([
                'total_amount' => $totalAmount,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'discount_amount' => $discountAmount,
                'grand_total' => $grandTotal,
            ]);
            
            Log::info('Order totals updated successfully');
            
        } catch (\Exception $e) {
            Log::error('ERROR in calculateOrderTotals: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Calcule les frais de livraison en fonction de règles définies.
     */
    private function calculateShippingCost(Order $order, float $subtotal): float
    {
        // RÈGLE 1: Livraison gratuite au-dessus d'un certain montant
        $freeShippingThreshold = 100000; // 100,000 FCFA
        if ($subtotal >= $freeShippingThreshold) {
            return 0;
        }
        
        // RÈGLE 2: Frais fixes par défaut
        $defaultShippingCost = 5000; // 5,000 FCFA par défaut
        
        // RÈGLE 3: Vérifier si le client a une adresse de livraison spécifique
        // et ajuster les frais en conséquence
        if ($order->shipping_address) {
            // Exemple: Frais supplémentaires pour les zones éloignées
            if (str_contains(strtolower($order->shipping_address), 'yaoundé')) {
                return 3000; // 3,000 FCFA pour Yaoundé
            }
            if (str_contains(strtolower($order->shipping_address), 'douala')) {
                return 4000; // 4,000 FCFA pour Douala
            }
        }
        
        // RÈGLE 4: Frais basés sur le poids total (si vous avez des données de poids)
        $totalWeight = $this->calculateOrderWeight($order);
        if ($totalWeight > 10) { // Plus de 10kg
            return 7500; // 7,500 FCFA pour les colis lourds
        }
        
        return $defaultShippingCost;
    }

    /**
     * Calcule le poids total de la commande (si vous avez des données de poids produits).
     */
    private function calculateOrderWeight(Order $order): float
    {
        $totalWeight = 0;
        
        foreach ($order->items as $item) {
            // Si vos produits ont un champ 'weight', utilisez-le
            // Sinon, utilisez une estimation basée sur la quantité
            $productWeight = $item->product->weight ?? 1; // 1kg par défaut
            $totalWeight += $productWeight * $item->quantity;
        }
        
        return $totalWeight;
    }

    /**
     * Met à jour une commande existante.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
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
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $order->update($validated);
            
            // RECALCULER LES FRAIS DE LIVRAISON si l'adresse a changé
            if ($order->wasChanged('shipping_address')) {
                $this->calculateOrderTotals($order);
            }

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Commande mise à jour avec succès !');
                
        } catch (\Exception $e) {
            Log::error('OrderController@update: ' . $e->getMessage());
            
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
            Log::error('OrderController@updateStatus: ' . $e->getMessage());
            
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
            Log::error('OrderController@cancel: ' . $e->getMessage());
            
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
        if (!in_array($order->status, [OrderStatusEnum::PENDING, OrderStatusEnum::CANCELLED])) {
            return redirect()
                ->route('orders.index')
                ->with('error', 'Seules les commandes en attente ou annulées peuvent être supprimées.');
        }

        try {
            $order->delete();
            
            Log::info('Commande supprimée: ' . $order->order_number);

            return redirect()
                ->route('orders.index')
                ->with('success', 'Commande supprimée avec succès !');
                
        } catch (\Exception $e) {
            Log::error('OrderController@destroy: ' . $e->getMessage());
            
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

        try {
            $products = Product::where('name', 'like', "%{$query}%")
                ->orWhere('sku', 'like', "%{$query}%")
                ->where('status', 'active')
                ->limit(10)
                ->get(['id', 'name', 'sku', 'selling_price', 'stock_quantity']);

            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('OrderController@searchProducts: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Erreur lors de la recherche de produits'
            ], 500);
        }
    }
}