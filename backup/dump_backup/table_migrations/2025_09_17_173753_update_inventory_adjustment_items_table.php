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
        // Vérifier si la table existe déjà
        if (!Schema::hasTable('inventory_adjustment_items')) {
            Schema::create('inventory_adjustment_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('adjustment_id')->constrained('inventory_adjustments')->onDelete('cascade');
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->integer('old_quantity')->default(0);
                $table->integer('new_quantity')->default(0);
                $table->integer('quantity_difference')->default(0);
                $table->string('reason')->nullable();
                $table->timestamps();
                
                // Indexes pour optimiser les performances
                $table->index(['adjustment_id', 'product_id']);
                $table->index('quantity_difference');
            });
        } else {
            // Mettre à jour la table existante si nécessaire
            Schema::table('inventory_adjustment_items', function (Blueprint $table) {
                // Ajouter les colonnes manquantes si elles n'existent pas
                if (!Schema::hasColumn('inventory_adjustment_items', 'adjustment_id')) {
                    $table->foreignId('adjustment_id')->constrained('inventory_adjustments')->onDelete('cascade');
                }
                
                if (!Schema::hasColumn('inventory_adjustment_items', 'product_id')) {
                    $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                }
                
                if (!Schema::hasColumn('inventory_adjustment_items', 'old_quantity')) {
                    $table->integer('old_quantity')->default(0);
                }
                
                if (!Schema::hasColumn('inventory_adjustment_items', 'new_quantity')) {
                    $table->integer('new_quantity')->default(0);
                }
                
                if (!Schema::hasColumn('inventory_adjustment_items', 'quantity_difference')) {
                    $table->integer('quantity_difference')->default(0);
                }
                
                if (!Schema::hasColumn('inventory_adjustment_items', 'reason')) {
                    $table->string('reason')->nullable();
                }
                
                // Ajouter les indexes s'ils n'existent pas
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $indexesFound = $sm->listTableIndexes('inventory_adjustment_items');
                
                if (!array_key_exists('inventory_adjustment_items_adjustment_id_product_id_index', $indexesFound)) {
                    $table->index(['adjustment_id', 'product_id']);
                }
                
                if (!array_key_exists('inventory_adjustment_items_quantity_difference_index', $indexesFound)) {
                    $table->index('quantity_difference');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustment_items');
    }
};