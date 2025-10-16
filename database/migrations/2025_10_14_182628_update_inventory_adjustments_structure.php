<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Table principale des ajustements
        if (!Schema::hasTable('inventory_adjustments')) {
            Schema::create('inventory_adjustments', function (Blueprint $table) {
                $table->id();
                $table->string('reference')->unique();
                $table->enum('type', ['increase', 'decrease', 'correction', 'loss', 'damage', 'theft', 'return', 'transfer']);
                $table->string('reason');
                $table->text('notes')->nullable();
                $table->enum('status', ['pending', 'approved', 'cancelled'])->default('pending');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamp('approved_at')->nullable();
                $table->integer('total_items')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Table des items d'ajustement
        if (!Schema::hasTable('inventory_adjustment_items')) {
            Schema::create('inventory_adjustment_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('adjustment_id')->constrained('inventory_adjustments')->onDelete('cascade');
                $table->foreignId('product_id')->constrained()->onDelete('cascade');
                $table->integer('old_quantity');
                $table->integer('new_quantity');
                $table->integer('quantity_difference');
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('inventory_adjustment_items');
        Schema::dropIfExists('inventory_adjustments');
    }
};