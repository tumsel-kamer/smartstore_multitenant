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
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->string('type'); // purchase, sale, adjustment, return, transfer
            $table->integer('quantity_change'); // Positive for incoming, negative for outgoing
            $table->integer('quantity_before');
            $table->integer('quantity_after');
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->string('reference_number')->nullable(); // PO number, invoice number, etc.
            $table->timestamp('movement_date')->useCurrent();
            $table->timestamps();

            $table->index(['product_id', 'movement_date']);
            $table->index(['type', 'movement_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory_movements');
    }
};