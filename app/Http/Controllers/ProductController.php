<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// ... autres use statements

class ProductController extends Controller
{
    /**
     * Appliquer les middlewares de permission au constructeur.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-produits')->only(['index', 'show', 'searchApi', 'getSuggestionsApi']);
        $this->middleware('can:creer-produits')->only(['create', 'store']);
        $this->middleware('can:modifier-produits')->only(['edit', 'update']);
        $this->middleware('can:supprimer-produits')->only(['destroy', 'trashed', 'restore', 'forceDelete']);
        $this->middleware('can:gerer-stock-produits')->only('adjustStock');
    }

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Validate sorting parameters to prevent malicious input
        $request->validate([
            'sort' => 'sometimes|in:name,code,category_name,price,quantity,stock_entry_date',
            'direction' => 'sometimes|in:asc,desc',
        ]);

        $query = Product::with('category');

        // Apply search and filters from the request
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', $searchTerm)
                  ->orWhere('code', 'LIKE', $searchTerm)
                  ->orWhere('description', 'LIKE', $searchTerm);
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Apply sorting
        $sortColumn = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');

        if ($sortColumn === 'category_name') {
            // Special handling for sorting by a related model's column name
            $query->select('products.*') // Avoid ambiguous 'id' column
                  ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $sortDirection);
        } else {
            $query->orderBy($sortColumn, $sortDirection);
        }

        // Paginate the results and keep filters in pagination links
        $products = $query->paginate(15)->withQueryString();

        // Data for filters and view components
        $categories = Category::orderBy('name')->get();
        $trashedCount = Product::onlyTrashed()->count();

        return view('products.index', compact('products', 'categories', 'trashedCount'));
    }

    /**
     * Show the form for creating a new product.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     *
     * @param \App\Http\Requests\StoreProductRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        // The incoming request is already validated by StoreProductRequest.
        $validatedData = $request->validated();

        // Create the product
        $product = Product::create($validatedData);

        // Redirect to the product's detail page with a success message.
        return redirect()->route('products.show', $product->id)
                         ->with('success', 'Produit créé avec succès.');
    }

    // ... reste du contrôleur (index, create, store, etc.)
}