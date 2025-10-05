<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleReturnsTableSeeder extends Seeder
{
    public function run()
    {
        // The sale_returns table is empty in your SQL dump
        // But we'll create some sample return data for testing
        
        // Get existing sales, products, and users
        $saleIds = DB::table('sales')->pluck('id')->toArray();
        $productIds = DB::table('products')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();
        $saleItemIds = DB::table('sale_items')->pluck('id')->toArray();

        if (empty($saleIds) || empty($productIds) || empty($userIds) || empty($saleItemIds)) {
            $this->command->warn('No sales, products, users, or sale items found. Skipping sale returns.');
            return;
        }

        $saleReturns = [];

        // Create a sample return for the first sale
        if (isset($saleIds[0]) && isset($productIds[0]) && isset($userIds[0]) && isset($saleItemIds[0])) {
            $saleReturns[] = [
                'sale_id' => $saleIds[0],
                'sale_item_id' => $saleItemIds[0],
                'product_id' => $productIds[0],
                'processed_by_user_id' => $userIds[0],
                'quantity_returned' => 1,
                'refund_amount' => 35000.00,
                'reason' => 'Product defect',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Create another sample return if we have enough data
        if (count($saleIds) > 1 && count($productIds) > 1 && count($userIds) > 0 && count($saleItemIds) > 1) {
            $saleReturns[] = [
                'sale_id' => $saleIds[1] ?? $saleIds[0],
                'sale_item_id' => $saleItemIds[1] ?? $saleItemIds[0],
                'product_id' => $productIds[1] ?? $productIds[0],
                'processed_by_user_id' => $userIds[0],
                'quantity_returned' => 1,
                'refund_amount' => 50000.00,
                'reason' => 'Customer changed mind',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($saleReturns)) {
            DB::table('sale_returns')->insertOrIgnore($saleReturns);
            $this->command->info('Created ' . count($saleReturns) . ' sale returns.');
        }
    }
}