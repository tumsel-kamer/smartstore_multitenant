<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\InventoryService;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Whitelist of sortable columns to prevent arbitrary sorting
        $sortableColumns = ['name', 'sku', 'price', 'quantity', 'stock_entry_date', 'created_at', 'category_name'];
        if (!in_array($sortBy, $sortableColumns)) {
            $sortBy = 'created_at';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = Product::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($sortBy === 'category_name') {
            $query->select('products.*') // Avoid ambiguous 'id' column
                  ->join('categories', 'products.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // Pass all necessary data to the view
        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'sortBy', 'sortDirection'));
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
        Product::create($request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit créé avec succès!');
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
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès!');
    }

    /**
     * Search for products for API usage (e.g., autocomplete).
     */
    public function searchApi(Request $request)
    {
        $term = $request->input('q');

        if (empty($term)) {
            return response()->json([]);
        }

        $products = Product::where('name', 'LIKE', "%{$term}%")
            ->orWhere('sku', 'LIKE', "%{$term}%")
            ->select('id', 'name', 'sku', 'quantity')
            ->take(10)
            ->get();

        return response()->json($products);
    }
}