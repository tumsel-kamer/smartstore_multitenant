<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\InventoryService;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Updated whitelist - removed 'sku' since column doesn't exist
        $sortableColumns = ['name', 'price', 'quantity', 'stock_entry_date', 'created_at', 'category_name'];
        if (!in_array($sortBy, $sortableColumns)) {
            $sortBy = 'created_at';
        }
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = Product::query()
            ->with('category')
            // Apply search filter - removed SKU search
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('description', 'like', "%{$search}%");
                });
            })
            // Apply category filter
            ->when($request->filled('category_id'), function ($q) use ($request) {
                $q->where('category_id', $request->input('category_id'));
            })
            // Apply stock status filter
            ->when($request->filled('stock_status'), function ($q) use ($request) {
                if ($request->input('stock_status') === 'in_stock') {
                    $q->where('quantity', '>', 0);
                } elseif ($request->input('stock_status') === 'out_of_stock') {
                    $q->where('quantity', '<=', 0);
                }
            })
            // Apply date range filter
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('stock_entry_date', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('stock_entry_date', '<=', $request->input('date_to')));

        // Apply sorting
        if ($sortBy === 'category_name') {
            $query->select('products.*') // Avoid ambiguous 'id' column
                  ->join('categories', 'products.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $trashedCount = Product::onlyTrashed()->count();

        // The view components get their state from the request, so no need to pass filter/sort variables.
        return view('products.index', compact('products', 'categories', 'trashedCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        // Si l'utilisateur veut ajouter un autre produit
        if ($request->input('action') === 'add_another') {
            return redirect()
                ->route('products.create')
                ->with('success', "Produit \"{$product->name}\" créé avec succès! Vous pouvez ajouter un autre produit.");
        }

        // Sinon, rediriger vers la liste
        return redirect()
            ->route('products.index')
            ->with('success', "Produit \"{$product->name}\" créé avec succès!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load(['category', 'inventoryMovements.user']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit mis à jour avec succès!');
    }

    /**
     * Handle a sale of a product.
     */
    public function sell(Request $request, Product $product, InventoryService $inventoryService): RedirectResponse
    {
        $request->validate([
            'quantity_sold' => ['required', 'integer', 'min:1', 'max:' . $product->quantity],
            'sale_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'quantity_sold.max' => 'La quantité à vendre ne peut pas dépasser le stock disponible.',
        ]);

        $quantitySold = (int) $request->input('quantity_sold');
        $quantityChange = -$quantitySold;
        $reason = $request->input('sale_reason') ?: "Vente de {$quantitySold} unité(s)";

        $inventoryService->recordMovement($product, $quantityChange, 'sale', $reason);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Vente de {$quantitySold} unité(s) de \"{$product->name}\" enregistrée avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        // To maintain data integrity, prevent deletion if the product is part of any sale.
        // We check for the existence of related sale items.
        if ($product->saleItems()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Impossible de supprimer ce produit car il est inclus dans au moins une vente.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès!');
    }

    /**
     * Recherche AJAX pour l’autocomplétion.
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $products = Product::where('name', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'price']);

        return response()->json($products);
    }

    /**
     * Search for products for API usage (e.g., autocomplete).
     */
    // public function searchApi(Request $request): JsonResponse
    // {
    //     $validated = $request->validate([
    //         'q' => 'nullable|string|min:2',
    //     ]);

    //     $term = $validated['q'] ?? null;

    //     if (!$term) {
    //         return response()->json([]);
    //     }
        
    //     $products = Product::query()
    //         ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
    //         ->where(function ($query) use ($term) {
    //             $query->where('products.name', 'LIKE', "%{$term}%")
    //                   ->orWhere('categories.name', 'LIKE', "%{$term}%");
    //         })
    //         ->where('products.quantity', '>', 0) // Only search for products in stock
    //         ->select(
    //             'products.id',
    //             'products.name',
    //             'products.price as selling_price',
    //             'products.quantity as stock_quantity',
    //             'categories.name as category_name'
    //         )
    //         ->take(10)
    //         ->get();

    //     return response()->json($products);
    // }

    /**
     * Display a listing of the trashed resources.
     *
     * @return \Illuminate\View\View
     */
    public function trashed(): View
    {
        $products = Product::onlyTrashed()->paginate(15);

        // You will need a view to display the trashed products
        return view('products.trashed', compact('products'));
    }

    /**
     * Restore a trashed product.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore(Product $product): RedirectResponse
    {
        $product->restore();

        return redirect()->route('products.trashed')
            ->with('success', 'Produit restauré avec succès!');
    }

    /**
     * Permanently delete a trashed product.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete(Product $product): RedirectResponse
    {
        $product->forceDelete();

        return redirect()->route('products.trashed')
            ->with('success', 'Produit supprimé définitivement avec succès!');
    }
}