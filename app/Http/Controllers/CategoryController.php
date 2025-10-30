<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Category;
use GuzzleHttp\RedirectMiddleware;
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
        // Get only parent categories with their children and products count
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
        // Get only parent categories for the dropdown
        $parentCategories = Category::parents()
            ->active()
            ->orderBy('name')
            ->get();
        
        return view('categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        // If parent_id is provided, ensure level is set to 2
        if (!empty($validated['parent_id'])) {
            $validated['level'] = 2;
        } else {
            $validated['level'] = 1;
        }
        
        $category = Category::create($validated);

        // Gérer les différentes actions possibles
        $action = $request->input('action', 'save');
        
        if ($action === 'save_and_add_subcategory' && $category->isParent()) {
            // Rediriger vers le formulaire de création avec la catégorie parente pré-sélectionnée
            return redirect()
                ->route('categories.create')
                ->with('success', 'Catégorie "' . $category->name . '" créée avec succès!')
                ->with('preselect_parent', $category->id)
                ->with('preselect_type', 'child');
        }
        
        if ($action === 'save_and_add_another') {
            // Rediriger vers un nouveau formulaire vierge
            return redirect()
                ->route('categories.create')
                ->with('success', 'Catégorie créée avec succès! Vous pouvez en ajouter une autre.');
        }

        // Action par défaut : retourner à la liste
        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie créée avec succès!');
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

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * 
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        // The 'level' attribute is now automatically set by the Category model's 'saving' event.
        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégoires mise à jour avec succès!');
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
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        // Get parent categories excluding the current category and its children
        $parentCategories = Category::parents()
            ->where('id', '!=', $category->id)
            ->active()
            ->orderBy('name')
            ->get();
        
        return view('categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        
        // Prevent circular reference
        if (!empty($validated['parent_id']) && $validated['parent_id'] == $category->id) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une catégorie ne peut pas être son propre parent.');
        }
        
        // Check if this category has children and we're trying to make it a child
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
        // Check if category has children
        if ($category->hasChildren()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des sous-catégories.');
        }
        
        // Check if category has products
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
     * Get all parent categories (categories without parent)
     * Used for cascading selects in product forms
     * 
     * @return JsonResponse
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
     * Used for cascading selects in product forms
     * 
     * @param Category $parent
     * @return JsonResponse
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
     * Returns parent categories with their children
     * 
     * @return JsonResponse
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