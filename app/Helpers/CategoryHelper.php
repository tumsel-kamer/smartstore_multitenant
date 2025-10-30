<?php

namespace App\Helpers;

use App\Models\Category;
use Illuminate\Support\Collection;

class CategoryHelper
{
    /**
     * Obtenir toutes les catégories sous forme d'arborescence pour les sélecteurs.
     * 
     * @param int|null $excludeId ID de catégorie à exclure (utile pour éviter les cycles)
     * @return Collection
     */
    public static function getTreeForSelect(?int $excludeId = null): Collection
    {
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $result = collect();

        foreach ($categories as $category) {
            if ($excludeId && $category->id === $excludeId) {
                continue;
            }

            // Ajouter la catégorie parente
            $result->push([
                'id' => $category->id,
                'name' => $category->name,
                'level' => 0,
                'display_name' => $category->name,
            ]);

            // Ajouter les sous-catégories
            foreach ($category->children()->where('status', 'active')->orderBy('name')->get() as $child) {
                if ($excludeId && $child->id === $excludeId) {
                    continue;
                }

                $result->push([
                    'id' => $child->id,
                    'name' => $child->name,
                    'level' => 1,
                    'display_name' => '── ' . $child->name,
                ]);
            }
        }

        return $result;
    }

    /**
     * Obtenir les statistiques globales des catégories.
     * 
     * @return array
     */
    public static function getGlobalStats(): array
    {
        $totalCategories = Category::count();
        $parentCategories = Category::whereNull('parent_id')->count();
        $childCategories = Category::whereNotNull('parent_id')->count();
        $activeCategories = Category::where('status', 'active')->count();
        $inactiveCategories = Category::where('status', 'inactive')->count();

        return [
            'total' => $totalCategories,
            'parents' => $parentCategories,
            'children' => $childCategories,
            'active' => $activeCategories,
            'inactive' => $inactiveCategories,
        ];
    }

    /**
     * Obtenir les catégories les plus populaires (avec le plus de produits).
     * 
     * @param int $limit
     * @return Collection
     */
    public static function getMostPopular(int $limit = 10): Collection
    {
        return Category::withCount('products')
            ->where('status', 'active')
            ->orderByDesc('products_count')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtenir les catégories vides (sans produits).
     * 
     * @return Collection
     */
    public static function getEmpty(): Collection
    {
        return Category::whereDoesntHave('products')
            ->whereDoesntHave('children')
            ->orderBy('name')
            ->get();
    }

    /**
     * Générer un tableau hiérarchique pour l'affichage.
     * 
     * @param Collection|null $categories
     * @return array
     */
    public static function buildHierarchy(?Collection $categories = null): array
    {
        if ($categories === null) {
            $categories = Category::with(['children.products', 'products'])
                ->whereNull('parent_id')
                ->orderBy('name')
                ->get();
        }

        $hierarchy = [];

        foreach ($categories as $category) {
            $hierarchy[] = [
                'category' => $category,
                'children' => $category->children,
                'products_count' => $category->products->count(),
                'total_products_count' => $category->total_products_count,
                'has_children' => $category->children->count() > 0,
            ];
        }

        return $hierarchy;
    }

    /**
     * Générer le fil d'Ariane (breadcrumb) pour une catégorie.
     * 
     * @param Category $category
     * @return array
     */
    public static function getBreadcrumb(Category $category): array
    {
        $breadcrumb = [];
        $current = $category;

        while ($current) {
            array_unshift($breadcrumb, [
                'id' => $current->id,
                'name' => $current->name,
                'url' => route('categories.show', $current),
            ]);
            $current = $current->parent;
        }

        return $breadcrumb;
    }

    /**
     * Exporter les catégories en format CSV.
     * 
     * @return string
     */
    public static function exportToCsv(): string
    {
        $categories = Category::with('parent')->orderBy('level')->orderBy('name')->get();
        
        $csv = "ID,Nom,Parent,Niveau,Statut,Description,Produits,Date de création\n";
        
        foreach ($categories as $category) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $category->id,
                $category->name,
                $category->parent ? $category->parent->name : 'Aucun',
                $category->level,
                $category->status === 'active' ? 'Actif' : 'Inactif',
                str_replace('"', '""', $category->description ?? ''),
                $category->products->count(),
                $category->created_at->format('d/m/Y H:i')
            );
        }
        
        return $csv;
    }

    /**
     * Réorganiser les niveaux de toutes les catégories.
     * Utile après des modifications manuelles de la base de données.
     * 
     * @return int Nombre de catégories mises à jour
     */
    public static function recalculateLevels(): int
    {
        $updated = 0;

        // Mettre à jour les catégories parentes (niveau 0)
        Category::whereNull('parent_id')->update(['level' => 0]);
        $updated += Category::whereNull('parent_id')->count();

        // Mettre à jour les sous-catégories (niveau 1)
        $parents = Category::whereNull('parent_id')->pluck('id');
        Category::whereIn('parent_id', $parents)->update(['level' => 1]);
        $updated += Category::whereIn('parent_id', $parents)->count();

        return $updated;
    }

    /**
     * Déplacer une catégorie et ses produits vers une autre catégorie.
     * 
     * @param Category $source
     * @param Category $destination
     * @return array
     */
    public static function mergeCategories(Category $source, Category $destination): array
    {
        // Déplacer tous les produits
        $productsCount = $source->products()->count();
        $source->products()->update(['category_id' => $destination->id]);

        // Déplacer toutes les sous-catégories
        $childrenCount = $source->children()->count();
        $source->children()->update([
            'parent_id' => $destination->id,
            'level' => $destination->level + 1
        ]);

        return [
            'products_moved' => $productsCount,
            'children_moved' => $childrenCount,
        ];
    }

    /**
     * Obtenir des suggestions de catégories basées sur un nom de produit.
     * 
     * @param string $productName
     * @return Collection
     */
    public static function suggestFromProductName(string $productName): Collection
    {
        $keywords = explode(' ', strtolower($productName));
        
        return Category::where('status', 'active')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) > 3) {
                        $query->orWhere('name', 'like', "%{$keyword}%");
                    }
                }
            })
            ->limit(5)
            ->get();
    }
}