<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

/**
 * API Controller dédiée à la recherche de produits
 * Optimisée pour les besoins d'autocomplétion et de recherche rapide
 */
class ProductSearchController extends Controller
{
    /**
     * Recherche de produits avec autocomplétion optimisée
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'q' => 'required|string|min:1|max:255',
                'limit' => 'nullable|integer|min:1|max:50',
                'context' => 'nullable|string|in:sale,inventory,general',
                'include_out_of_stock' => 'nullable|boolean',
                'category_id' => 'nullable|exists:categories,id',
            ]);

            $query = trim($validated['q']);
            $limit = $validated['limit'] ?? 15;
            $context = $validated['context'] ?? 'general';
            $includeOutOfStock = $validated['include_out_of_stock'] ?? false;
            $categoryId = $validated['category_id'] ?? null;

            // Cache key pour optimiser les recherches répétées
            $cacheKey = "product_search:" . md5($query . $limit . $context . (int)$includeOutOfStock . $categoryId);
            
            $results = Cache::remember($cacheKey, 300, function () use ($query, $limit, $context, $includeOutOfStock, $categoryId) {
                return $this->performSearch($query, $limit, $context, $includeOutOfStock, $categoryId);
            });

            return response()->json([
                'success' => true,
                'data' => $results,
                'meta' => [
                    'query' => $query,
                    'count' => count($results),
                    'limit' => $limit,
                    'context' => $context,
                    'cached' => Cache::has($cacheKey)
                ]
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Données de recherche invalides',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur recherche produits API', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Recherche spécialisée pour les ventes
     * Inclut les informations de prix et stock nécessaires
     */
    public function searchForSales(Request $request): JsonResponse
    {
        $request->merge(['context' => 'sale']);
        return $this->search($request);
    }

    /**
     * Recherche par code-barres
     */
    public function searchByBarcode(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'barcode' => 'required|string|max:255'
            ]);

            $product = Product::with('category')
                ->where('barcode', $validated['barcode'])
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produit non trouvé pour ce code-barres'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatProductForResponse($product, 'sale')
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur recherche par code-barres', [
                'barcode' => $request->barcode,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche par code-barres'
            ], 500);
        }
    }

    /**
     * Suggestions de produits basées sur l'historique des ventes
     */
    public function getSuggestions(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'limit' => 'nullable|integer|min:1|max:20',
                'customer_id' => 'nullable|exists:customers,id',
                'exclude_ids' => 'nullable|array',
                'exclude_ids.*' => 'integer|exists:products,id'
            ]);

            $limit = $validated['limit'] ?? 10;
            $customerId = $validated['customer_id'] ?? null;
            $excludeIds = $validated['exclude_ids'] ?? [];

            $products = $this->getSuggestedProducts($limit, $customerId, $excludeIds);

            return response()->json([
                'success' => true,
                'data' => $products,
                'meta' => [
                    'count' => count($products),
                    'type' => 'suggestions',
                    'customer_specific' => !is_null($customerId)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur suggestions produits', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des suggestions'
            ], 500);
        }
    }

    /**
     * Vérification rapide de disponibilité d'un produit
     */
    public function checkAvailability(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'available' => $product->quantity > 0,
                'quantity' => $product->quantity,
                'price' => $product->selling_price ?? $product->price,
                'status' => $product->status
            ]
        ]);
    }

    /**
     * Effectue la recherche selon le contexte
     */
    private function performSearch(string $query, int $limit, string $context, bool $includeOutOfStock, ?int $categoryId): array
    {
        $queryBuilder = Product::with('category')
            ->where(function ($q) use ($query) {
                // Recherche prioritaire par correspondance exacte du début
                $q->where('name', 'like', $query . '%')
                  ->orWhere('code', 'like', $query . '%')
                  ->orWhere('barcode', 'like', $query . '%');
            })
            ->orWhere(function ($q) use ($query) {
                // Recherche secondaire par correspondance partielle
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            });

        // Filtrage par catégorie
        if ($categoryId) {
            $queryBuilder->where('category_id', $categoryId);
        }

        // Filtrage par stock selon le contexte
        if (!$includeOutOfStock && $context === 'sale') {
            $queryBuilder->where('quantity', '>', 0);
        }

        // Tri par pertinence
        $queryBuilder->orderByRaw("
            CASE 
                WHEN name LIKE ? THEN 1
                WHEN code LIKE ? THEN 2  
                WHEN barcode LIKE ? THEN 3
                WHEN name LIKE ? THEN 4
                ELSE 5
            END, name ASC
        ", [$query . '%', $query . '%', $query . '%', '%' . $query . '%']);

        $products = $queryBuilder->limit($limit)->get();

        return $products->map(function ($product) use ($context) {
            return $this->formatProductForResponse($product, $context);
        })->toArray();
    }

    /**
     * Formate un produit pour la réponse selon le contexte
     */
    private function formatProductForResponse(Product $product, string $context): array
    {
        $baseData = [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'barcode' => $product->barcode,
            'description' => $product->description,
            'status' => $product->status,
        ];

        // Données spécifiques selon le contexte
        switch ($context) {
            case 'sale':
                return array_merge($baseData, [
                    'selling_price' => (float) ($product->selling_price ?? $product->price ?? 0),
                    'unit_price' => (float) ($product->price ?? 0),
                    'stock_quantity' => (int) $product->quantity,
                    'category_name' => $product->category?->name,
                    'category_id' => $product->category_id,
                    'is_available' => $product->quantity > 0 && $product->status === 'active',
                    'stock_status' => $this->getStockStatus($product->quantity),
                ]);

            case 'inventory':
                return array_merge($baseData, [
                    'price' => (float) ($product->price ?? 0),
                    'selling_price' => (float) ($product->selling_price ?? 0),
                    'quantity' => (int) $product->quantity,
                    'stock_entry_date' => $product->stock_entry_date?->format('Y-m-d'),
                    'category_name' => $product->category?->name,
                    'stock_status' => $this->getStockStatus($product->quantity),
                ]);

            default: // general
                return array_merge($baseData, [
                    'price' => (float) ($product->price ?? 0),
                    'quantity' => (int) $product->quantity,
                    'category_name' => $product->category?->name,
                ]);
        }
    }

    /**
     * Détermine le statut du stock
     */
    private function getStockStatus(int $quantity): string
    {
        if ($quantity <= 0) {
            return 'out_of_stock';
        } elseif ($quantity <= 5) { // Seuil configurable
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    /**
     * Récupère les produits suggérés basés sur l'historique
     */
    private function getSuggestedProducts(int $limit, ?int $customerId, array $excludeIds): array
    {
        $query = Product::with('category')
            ->where('quantity', '>', 0)
            ->where('status', 'active');

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        // Si client spécifié, prioriser ses achats précédents
        if ($customerId) {
            $query->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
                  ->leftJoin('sales', 'sale_items.sale_id', '=', 'sales.id')
                  ->where(function ($q) use ($customerId) {
                      $q->where('sales.customer_id', $customerId)
                        ->orWhereNull('sales.customer_id'); // Inclure aussi produits jamais achetés
                  })
                  ->select('products.*')
                  ->groupBy('products.id')
                  ->orderByRaw('COUNT(sale_items.id) DESC, products.name ASC');
        } else {
            // Sinon, produits les plus vendus
            $query->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
                  ->select('products.*')
                  ->groupBy('products.id')
                  ->orderByRaw('COUNT(sale_items.id) DESC, products.name ASC');
        }

        $products = $query->limit($limit)->get();

        return $products->map(function ($product) {
            return $this->formatProductForResponse($product, 'sale');
        })->toArray();
    }

    /**
     * Clear search cache (utile pour l'administration)
     */
    public function clearCache(): JsonResponse
    {
        try {
            Cache::tags(['product_search'])->flush();
            
            return response()->json([
                'success' => true,
                'message' => 'Cache de recherche vidé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du vidage du cache'
            ], 500);
        }
    }
}