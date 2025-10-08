<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('purchase_order_id')->nullable()->constrained()->onDelete('set null'); // Rendre nullable
            $table->enum('type', ['in', 'out', 'adjustment', 'transfer', 'return']);
            $table->integer('quantity');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('reference')->unique();
            $table->text('reason');
            $table->text('notes')->nullable();
            $table->dateTime('movement_date');
            $table->string('source_location')->nullable();
            $table->string('destination_location')->nullable();
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->timestamps();

            // Index pour les performances
            $table->index(['product_id', 'movement_date']);
            $table->index(['type', 'movement_date']);
            $table->index('reference');
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory_movements');
    }
};