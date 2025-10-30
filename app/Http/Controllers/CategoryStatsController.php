<?php

namespace App\Http\Controllers;

use App\Helpers\CategoryHelper;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CategoryStatsController extends Controller
{
    /**
     * Afficher les statistiques des catégories.
     */
    public function index(): View
    {
        $stats = CategoryHelper::getGlobalStats();
        $mostPopular = CategoryHelper::getMostPopular(10);
        $emptyCategories = CategoryHelper::getEmpty();

        // Calculer la valeur du stock par catégorie
        $categories = Category::with(['products'])
            ->where('status', 'active')
            ->get()
            ->map(function ($category) {
                $stockValue = $category->products->sum(function ($product) {
                    return $product->selling_price * $product->stock;
                });
                
                return [
                    'category' => $category,
                    'products_count' => $category->products->count(),
                    'stock_value' => $stockValue,
                ];
            })
            ->sortByDesc('stock_value')
            ->take(10);

        return view('categories.stats', compact('stats', 'mostPopular', 'emptyCategories', 'categories'));
    }

    /**
     * Exporter les catégories en CSV.
     */
    public function export(): Response
    {
        $csv = CategoryHelper::exportToCsv();
        
        $filename = 'categories_' . date('Y-m-d_His') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * API pour obtenir les catégories pour un sélecteur.
     */
    public function forSelect(Request $request)
    {
        $excludeId = $request->query('exclude');
        $categories = CategoryHelper::getTreeForSelect($excludeId);
        
        return response()->json($categories);
    }

    /**
     * Recalculer les niveaux des catégories.
     */
    public function recalculateLevels()
    {
        $updated = CategoryHelper::recalculateLevels();
        
        return redirect()
            ->back()
            ->with('success', "{$updated} catégories ont été mises à jour.");
    }

    /**
     * Fusionner deux catégories.
     */
    public function merge(Request $request)
    {
        $request->validate([
            'source_id' => 'required|exists:categories,id',
            'destination_id' => 'required|exists:categories,id|different:source_id',
        ]);

        $source = Category::findOrFail($request->source_id);
        $destination = Category::findOrFail($request->destination_id);

        $result = CategoryHelper::mergeCategories($source, $destination);

        // Supprimer la catégorie source après fusion
        $source->delete();

        return redirect()
            ->route('categories.show', $destination)
            ->with('success', "Fusion réussie ! {$result['products_moved']} produit(s) et {$result['children_moved']} sous-catégorie(s) ont été déplacés.");
    }
}