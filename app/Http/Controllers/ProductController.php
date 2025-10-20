<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse; 
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Appliquer les middlewares de permission au constructeur.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-produits')->only(['index', 'show', 'searchApi', 'getSuggestionsApi']);
        $this->middleware('can:creer-produits')->only(['create', 'store', 'quickStore']);
        $this->middleware('can:modifier-produits')->only(['edit', 'update']);
        $this->middleware('can:supprimer-produits')->only(['destroy', 'trashed', 'restore', 'forceDelete']);
        $this->middleware('can:importer-donnees')->only(['importForm', 'import']);
        $this->middleware('can:exporter-donnees')->only(['export']);
    }

    /**
     * Display a listing of the resource.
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
            $query->select('products.*')
                  ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $sortDirection);
        } else {
            $query->orderBy($sortColumn, $sortDirection);
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $trashedCount = Product::onlyTrashed()->count();

        return view('products.index', compact('products', 'categories', 'trashedCount'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        $product = Product::create($validatedData);

        return redirect()->route('products.show', $product->id)
                         ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }   

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $validatedData = $request->validated();
        $product->update($validatedData);

        return redirect()->route('products.show', $product->id)
                         ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Afficher la liste des produits supprimés (soft deleted)
     */
    public function trashed(Request $request)
    {
        $query = Product::onlyTrashed();
    
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
    
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }
    
        $sortBy = $request->get('sort_by', 'deleted_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
    
        $trashedProducts = $query->with(['category'])->paginate(15);
        $categories = Category::orderBy('name')->get();
    
        return view('products.trashed', compact('trashedProducts', 'categories'));
    }

    /**
     * Restaurer un produit supprimé
     */
    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
    
        return redirect()->route('products.trashed')
            ->with('success', "Le produit '{$product->name}' a été restauré avec succès.");
    }

    /**
     * Supprimer définitivement un produit
     */
    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $productName = $product->name;
    
        if ($product->image && Storage::exists('public/products/' . $product->image)) {
            Storage::delete('public/products/' . $product->image);
        }
    
        $product->forceDelete();
    
        return redirect()->route('products.trashed')
            ->with('success', "Le produit '{$productName}' a été supprimé définitivement.");
    }

    /**
     * Soft delete un produit
     */
    public function destroy(Product $product)
    {
        $product->delete();
    
        return redirect()->route('products.index')
            ->with('success', "Le produit '{$product->name}' a été supprimé. Vous pouvez le restaurer depuis la corbeille.");
    }

    // ==================== IMPORT/EXPORT ====================

    /**
     * Afficher le formulaire d'importation
     */
    public function importForm(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('products.import', compact('categories'));
    }

    /**
     * Gérer l'importation des produits depuis un fichier CSV/Excel
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240', // Max 10MB
            'default_category_id' => 'nullable|exists:categories,id',
        ]);

        try {
            $file = $request->file('import_file');
            $extension = $file->getClientOriginalExtension();
            
            // Déterminer le délimiteur
            $delimiter = $request->input('delimiter', ',');
            
            // Compteurs pour le rapport
            $imported = 0;
            $updated = 0;
            $errors = [];
            $skipped = 0;

            DB::beginTransaction();

            if (in_array($extension, ['csv', 'txt'])) {
                // Traitement CSV
                $handle = fopen($file->getRealPath(), 'r');
                
                // Lire la première ligne (en-têtes)
                $headers = fgetcsv($handle, 0, $delimiter);
                
                if (!$headers) {
                    throw new \Exception('Fichier CSV vide ou format invalide.');
                }
                
                // Normaliser les en-têtes
                $headers = array_map(function($header) {
                    return strtolower(trim($header));
                }, $headers);
                
                // Vérifier les colonnes obligatoires
                $requiredColumns = ['name', 'price'];
                foreach ($requiredColumns as $required) {
                    if (!in_array($required, $headers)) {
                        throw new \Exception("La colonne '{$required}' est obligatoire.");
                    }
                }
                
                $lineNumber = 1;
                
                // Lire les données
                while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                    $lineNumber++;
                    
                    if (count($data) !== count($headers)) {
                        $errors[] = "Ligne {$lineNumber}: Nombre de colonnes incorrect.";
                        $skipped++;
                        continue;
                    }
                    
                    $row = array_combine($headers, $data);
                    
                    try {
                        // Validation des données
                        if (empty(trim($row['name']))) {
                            $errors[] = "Ligne {$lineNumber}: Le nom du produit est obligatoire.";
                            $skipped++;
                            continue;
                        }
                        
                        // Préparer les données du produit
                        $productData = [
                            'name' => trim($row['name']),
                            'price' => $this->parsePrice($row['price'] ?? 0),
                            'description' => $row['description'] ?? null,
                            'quantity' => isset($row['quantity']) ? (int)$row['quantity'] : 0,
                            'min_stock_level' => isset($row['min_stock_level']) ? (int)$row['min_stock_level'] : null,
                            'unit' => $row['unit'] ?? 'pièce',
                        ];
                        
                        // Gérer le code produit
                        if (!empty($row['code'])) {
                            $productData['code'] = trim($row['code']);
                        } else {
                            $productData['code'] = $this->generateProductCode();
                        }
                        
                        // Gérer la catégorie
                        if (!empty($row['category'])) {
                            $category = Category::where('name', trim($row['category']))->first();
                            if (!$category) {
                                // Créer la catégorie si elle n'existe pas
                                $category = Category::create([
                                    'name' => trim($row['category']),
                                    'description' => "Créée automatiquement lors de l'importation"
                                ]);
                            }
                            $productData['category_id'] = $category->id;
                        } elseif ($request->filled('default_category_id')) {
                            $productData['category_id'] = $request->default_category_id;
                        }
                        
                        // Vérifier si le produit existe (par code)
                        $existingProduct = Product::where('code', $productData['code'])->first();
                        
                        if ($existingProduct) {
                            // Mise à jour du produit existant
                            $existingProduct->update($productData);
                            $updated++;
                        } else {
                            // Création d'un nouveau produit
                            Product::create($productData);
                            $imported++;
                        }
                        
                    } catch (\Exception $e) {
                        $errors[] = "Ligne {$lineNumber}: " . $e->getMessage();
                        $skipped++;
                        Log::error("Erreur importation produit ligne {$lineNumber}", [
                            'error' => $e->getMessage(),
                            'data' => $row
                        ]);
                    }
                }
                
                fclose($handle);
                
            } elseif (in_array($extension, ['xlsx', 'xls'])) {
                // Pour Excel, vous pouvez utiliser PhpSpreadsheet ou Maatwebsite/Excel
                throw new \Exception('Import Excel non encore implémenté. Utilisez le format CSV.');
            }
            
            DB::commit();
            
            // Préparer le message de succès
            $message = "Importation terminée: {$imported} produit(s) créé(s), {$updated} mis à jour";
            
            if ($skipped > 0) {
                $message .= ", {$skipped} ligne(s) ignorée(s)";
            }
            
            if (!empty($errors)) {
                session()->flash('import_errors', $errors);
                session()->flash('warning', $message . ". Voir les erreurs ci-dessous.");
            } else {
                session()->flash('success', $message . '.');
            }
            
            return redirect()->route('products.index');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur lors de l\'importation des produits', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'importation: ' . $e->getMessage());
        }
    }

    /**
     * Exporter les produits en CSV
     */
    public function export(Request $request)
    {
        try {
            $query = Product::with('category');
            
            // Appliquer les filtres si présents
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            }
            
            $products = $query->get();
            
            // Créer le fichier CSV
            $filename = 'products_export_' . date('Y-m-d_His') . '.csv';
            $handle = fopen('php://temp', 'r+');
            
            // En-têtes CSV
            fputcsv($handle, [
                'Code',
                'Nom',
                'Description',
                'Catégorie',
                'Prix',
                'Quantité',
                'Stock Minimum',
                'Unité',
                'Date d\'entrée',
                'Date de création'
            ]);
            
            // Données
            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->code,
                    $product->name,
                    $product->description,
                    $product->category ? $product->category->name : '',
                    $product->price,
                    $product->quantity,
                    $product->min_stock_level,
                    $product->unit,
                    $product->stock_entry_date ? $product->stock_entry_date->format('Y-m-d') : '',
                    $product->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            rewind($handle);
            $csv = stream_get_contents($handle);
            fclose($handle);
            
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'exportation des produits', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Erreur lors de l\'exportation: ' . $e->getMessage());
        }
    }

    // ==================== MÉTHODES UTILITAIRES ====================

    /**
     * Parser un prix depuis différents formats
     */
    private function parsePrice($value): float
    {
        // Nettoyer le prix (supprimer les espaces, symboles monétaires, etc.)
        $value = trim($value);
        $value = str_replace([' ', 'FCFA', 'XAF', '$', '€'], '', $value);
        $value = str_replace(',', '.', $value);
        
        return (float)$value;
    }

    /**
     * Générer un code produit unique
     */
    private function generateProductCode(): string
    {
        do {
            $code = 'PRD-' . strtoupper(Str::random(8));
        } while (Product::where('code', $code)->exists());
        
        return $code;
    }

    /**
     * Création rapide de produit (pour les devis/ventes)
     */
    public function quickStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'nullable|integer|min:0',
        ]);

        $validated['code'] = $this->generateProductCode();
        
        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'product' => $product,
            'message' => 'Produit créé avec succès'
        ]);
    }
}