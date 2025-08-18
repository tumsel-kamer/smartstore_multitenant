<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SalesService
{
    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'discount_percentage' => $data['discount_percentage'] ?? 0,
                'notes' => $data['notes'] ?? null
            ]);

            foreach ($data['items'] as $item) {
                $this->addItemToSale($sale, $item);
            }

            $sale->calculateTotal();
            return $sale->fresh(['items.product']);
        });
    }

    public function addItemToSale(Sale $sale, array $itemData): void
    {
        $product = Product::findOrFail($itemData['product_id']);
        
        if ($product->stock_quantity < $itemData['quantity']) {
            throw new \Exception("Stock insuffisant pour {$product->name}");
        }

        $sale->items()->create([
            'product_id' => $itemData['product_id'],
            'quantity' => $itemData['quantity'],
            'unit_price' => $product->selling_price,
        ]);

        $product->decrement('stock_quantity', $itemData['quantity']);
    }

    public function getSalesReport(array $filters = []): array
    {
        $query = Sale::query();

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $sales = $query->with(['items.product'])->get();

        return [
            'total_sales' => $sales->count(),
            'total_revenue' => $sales->sum('total_amount'),
            'average_sale' => $sales->avg('total_amount'),
            'top_products' => $this->getTopSellingProducts($filters),
        ];
    }

    private function getTopSellingProducts(array $filters): array
    {
        // Logique pour récupérer les produits les plus vendus
        return [];
    }
}