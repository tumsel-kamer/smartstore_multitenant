<?php

use App\Models\Order;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 10, 2)
                ->after('notes')
                ->default(0.00)
                ->comment('Montant total des articles avant taxes et frais de port');
        });

        // If you are on an older version of Laravel or not using a model, you can use the DB facade.
        // For this example, we'll use the Eloquent model which is cleaner.
        // This assumes an Order model with an 'items' relationship.
        // We use chunkById to process records in batches to conserve memory on large tables.
        Order::with('items')->chunkById(200, function ($orders) {
            foreach ($orders as $order) {
                // Calculate the subtotal. This assumes each item has 'unit_price' and 'quantity'.
                // Adjust the logic here to match your application's structure.
                $subtotal = $order->items->sum(function ($item) {
                    return $item->unit_price * $item->quantity;
                });

                $order->update(['subtotal_amount' => $subtotal]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('subtotal_amount');
        });
    }
};
