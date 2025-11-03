<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = Category::parents()
            ->with(['children.products', 'products'])
            ->withCount('products')
            ->orderBy('name')
            ->get();
        
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $parentCategories = Category::parents()
            ->active()
            ->orderBy('name')
            ->get();
        
        return view('categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage (single category).
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        if (!empty($validated['parent_id'])) {
            $validated['level'] = 2;
        } else {
            $validated['level'] = 1;
        }
        
        $category = Category::create($validated);

        $action = $request->input('action', 'save');
        
        if ($action === 'save_and_add_subcategory' && $category->isParent()) {
            return redirect()
                ->route('categories.create')
                ->with('success', 'Catégorie "' . $category->name . '" créée avec succès!')
                ->with('preselect_parent', $category->id)
                ->with('preselect_type', 'child');
        }
        
        if ($action === 'save_and_add_another') {
            return redirect()
                ->route('categories.create')
                ->with('success', 'Catégorie créée avec succès! Vous pouvez en ajouter une autre.');
        }

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie créée avec succès!');
    }

    /**
     * Store a parent category with multiple subcategories at once
     */
    public function storeMultiple(Request $request): RedirectResponse
    {
        $request->validate([
            'parent.name' => 'required|string|max:255',
            'parent.status' => 'required|in:active,inactive',
            'parent.description' => 'nullable|string',
            'subcategories' => 'nullable|array',
            'subcategories.*.name' => 'required|string|max:255',
            'subcategories.*.status' => 'required|in:active,inactive',
            'subcategories.*.description' => 'nullable|string',
        ]);

        try {
            \DB::beginTransaction();

            // Créer la catégorie parente
            $parent = Category::create([
                'name' => $request->input('parent.name'),
                'status' => $request->input('parent.status'),
                'description' => $request->input('parent.description'),
                'level' => 1,
                'parent_id' => null,
            ]);

            // Créer les sous-catégories
            $subcategoriesCount = 0;
            if ($request->has('subcategories')) {
                foreach ($request->input('subcategories') as $subcategory) {
                    if (!empty($subcategory['name'])) {
                        Category::create([
                            'name' => $subcategory['name'],
                            'status' => $subcategory['status'],
                            'description' => $subcategory['description'] ?? null,
                            'parent_id' => $parent->id,
                            'level' => 2,
                        ]);
                        $subcategoriesCount++;
                    }
                }
            }

            \DB::commit();

            $message = $subcategoriesCount > 0 
                ? "Catégorie \"{$parent->name}\" créée avec {$subcategoriesCount} sous-catégorie(s) !"
                : "Catégorie \"{$parent->name}\" créée avec succès !";

            return redirect()
                ->route('categories.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    /**
     * Add new subcategories to an existing parent category
     */
    public function addSubcategories(Request $request, Category $category): RedirectResponse
    {
        // Vérifier que c'est bien une catégorie parente
        if (!$category->isParent()) {
            return redirect()
                ->back()
                ->with('error', 'Vous ne pouvez ajouter des sous-catégories qu\'à une catégorie principale.');
        }

        $request->validate([
            'new_subcategories' => 'required|array|min:1',
            'new_subcategories.*.name' => 'required|string|max:255',
            'new_subcategories.*.status' => 'required|in:active,inactive',
            'new_subcategories.*.description' => 'nullable|string',
        ]);

        try {
            \DB::beginTransaction();

            $count = 0;
            foreach ($request->input('new_subcategories') as $subcategory) {
                if (!empty($subcategory['name'])) {
                    Category::create([
                        'name' => $subcategory['name'],
                        'status' => $subcategory['status'],
                        'description' => $subcategory['description'] ?? null,
                        'parent_id' => $category->id,
                        'level' => 2,
                    ]);
                    $count++;
                }
            }

            \DB::commit();

            return redirect()
                ->route('categories.edit', $category)
                ->with('success', "{$count} sous-catégorie(s) ajoutée(s) avec succès !");

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de l\'ajout : ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id','!=', $category->id)
            ->orderBy('name')
            ->get();

        $category->load('children.products');

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): View
    {
        $category->load(['products' => function($query) {
            $query->orderBy('name');
        }, 'children.products', 'parent']);
        
        return view('categories.show', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        
        if (!empty($validated['parent_id']) && $validated['parent_id'] == $category->id) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une catégorie ne peut pas être son propre parent.');
        }
        
        if (!empty($validated['parent_id']) && $category->hasChildren()) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une catégorie parent contenant des sous-catégories ne peut pas devenir une sous-catégorie.');
        }
        
        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie mise à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->hasChildren()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des sous-catégories.');
        }
        
        if ($category->products()->count() > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle est associée à des produits.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès!');
    }

    /**
     * Get subcategories for a parent category (AJAX).
     */
    public function getSubcategories(Request $request): JsonResponse
    {
        $parentId = $request->input('parent_id');
        
        if (!$parentId) {
            return response()->json([]);
        }
        
        $subcategories = Category::where('parent_id', $parentId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($subcategories);
    }

    /**
     * Get all parent categories
     */
    public function getParentCategories(): JsonResponse
    {
        $parents = Category::whereNull('parent_id')
            ->active()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($parents);
    }

    /**
     * Get child categories for a specific parent
     */
    public function getChildCategories(Category $parent): JsonResponse
    {
        $children = $parent->children()
            ->active()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);
        
        return response()->json($children);
    }

    /**
     * Get complete category hierarchy
     */
    public function getCategoryHierarchy(): JsonResponse
    {
        $categories = Category::whereNull('parent_id')
            ->active()
            ->with(['children' => function ($query) {
                $query->active()->withCount('products')->orderBy('name');
            }])
            ->withCount('products')
            ->orderBy('name')
            ->get();
        
        return response()->json($categories);
    }
}