<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Category;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Récupérer uniquement les catégories parentes avec leurs enfants
        $categories = Category::whereNull('parent_id')
            ->with(['children.products','products'])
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
        // Récupérer toutes les catégories pour le sélecteur parent
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        // The 'level' attribute is now automatically set by the Category model's 'saving' event.
        Category::create($data);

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
        }]);
        
        return view('categories.show', compact('category'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        // Vérifier si la catégorie a des sous-catégories
        if ($category->children()->count() > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des sous-catégories. Veuillez d\'abord les supprimer ou les déplacer.');
        }

        // Vérifier si la catégorie a des produits associés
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
}