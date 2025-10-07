<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Rename 'sku' to 'code' to match model
            $table->renameColumn('sku', 'code');
            
            // Add missing columns from your model
            $table->string('barcode')->nullable()->after('code');
            $table->decimal('selling_price', 10, 2)->nullable()->after('price');
            $table->integer('stock_quantity')->default(0)->after('quantity');
            $table->date('stock_entry_date')->nullable()->after('stock_quantity');
            $table->string('image')->nullable()->after('stock_entry_date');
            $table->string('status')->default('active')->after('image');
            $table->foreignId('category_id')->nullable()->after('status');
            $table->boolean('restricted')->default(false)->after('category_id');
            $table->integer('min_stock_alert')->default(0)->after('restricted');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            // Reverse the changes
            $table->renameColumn('code', 'sku');
            $table->dropColumn([
                'barcode',
                'selling_price',
                'stock_quantity',
                'stock_entry_date',
                'image',
                'status',
                'category_id',
                'restricted',
                'min_stock_alert'
            ]);
        });
    }
};