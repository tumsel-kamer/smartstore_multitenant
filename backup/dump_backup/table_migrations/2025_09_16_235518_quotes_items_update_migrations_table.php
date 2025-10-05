<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quote_items', function (Blueprint $table) {
            // Ajout des nouvelles colonnes si elles n'existent pas
            if (!Schema::hasColumn('quote_items', 'quote_id')) {
                $table->foreignId('quote_id')->constrained()->onDelete('cascade')->after('id');
            }
            if (!Schema::hasColumn('quote_items', 'product_id')) {
                $table->foreignId('product_id')->constrained()->onDelete('cascade')->after('quote_id');
            }
            if (!Schema::hasColumn('quote_items', 'quantity')) {
                $table->integer('quantity')->after('product_id');
            }
            if (!Schema::hasColumn('quote_items', 'unit_price')) {
                $table->decimal('unit_price', 12, 2)->after('quantity');
            }
            if (!Schema::hasColumn('quote_items', 'total_price')) {
                $table->decimal('total_price', 12, 2)->after('unit_price');
            }
            if (!Schema::hasColumn('quote_items', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0)->after('total_price');
            }
            if (!Schema::hasColumn('quote_items', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('quote_items', 'description')) {
                $table->text('description')->nullable()->after('discount_percentage');
            }
        });
    }

    public function down()
    {
        Schema::table('quote_items', function (Blueprint $table) {
            // Suppression des clés étrangères en premier
            $table->dropForeign(['quote_id']);
            $table->dropForeign(['product_id']);
            
            // Suppression des colonnes
            $table->dropColumn([
                'quote_id',
                'product_id',
                'quantity',
                'unit_price',
                'total_price',
                'discount_amount',
                'discount_percentage',
                'description'
            ]);
        });
    }
};