<?php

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
        Schema::table('products', function (Blueprint $table) {
            // Add selling_price column (separate from cost price)
            $table->decimal('selling_price', 10, 2)->nullable()->after('price');
            
            // Add barcode column for barcode scanning
            $table->string('barcode')->nullable()->after('sku');
            
            // Add unit_price column (for different packaging units)
            $table->decimal('unit_price', 10, 2)->nullable()->after('selling_price');
            
            // Add stock_quantity as alias or separate stock tracking
            $table->integer('stock_quantity')->default(0)->after('quantity');
            
            // Add indexes for better search performance
            $table->index('sku');
            $table->index('barcode');
            $table->index(['status', 'quantity']);
        });
        
        // Copy existing price to selling_price for existing records
        DB::statement('UPDATE products SET selling_price = price WHERE selling_price IS NULL');
        DB::statement('UPDATE products SET unit_price = price WHERE unit_price IS NULL');
        DB::statement('UPDATE products SET stock_quantity = quantity WHERE stock_quantity = 0');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['sku']);
            $table->dropIndex(['barcode']);
            $table->dropIndex(['status', 'quantity']);
            
            $table->dropColumn([
                'selling_price',
                'barcode', 
                'unit_price',
                'stock_quantity'
            ]);
        });
    }
};
