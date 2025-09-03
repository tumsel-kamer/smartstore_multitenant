<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('sale_items', 'sale_id')) {
                $table->unsignedBigInteger('sale_id')->after('id');
                $table->foreign('sale_id')->references('id')->on('sales')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('sale_items', 'product_id')) {
                $table->unsignedBigInteger('product_id')->after('sale_id');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('sale_items', 'quantity')) {
                $table->integer('quantity')->default(1)->after('product_id');
            }
            
            if (!Schema::hasColumn('sale_items', 'unit_price')) {
                $table->decimal('unit_price', 15, 2)->after('quantity');
            }
            
            if (!Schema::hasColumn('sale_items', 'total_price')) {
                $table->decimal('total_price', 15, 2)->storedAs('quantity * unit_price')->after('unit_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['sale_id']);
            $table->dropForeign(['product_id']);
            $table->dropColumn(['sale_id', 'product_id', 'quantity', 'unit_price', 'total_price']);
        });
    }
};
