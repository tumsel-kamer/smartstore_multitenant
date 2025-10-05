<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sale_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('processed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('quantity_returned')->comment('The quantity of this specific item being returned.');
            $table->decimal('refund_amount', 10, 2)->comment('The total amount refunded for this line item.');
            $table->text('reason')->nullable();
            $table->string('status')->default('completed')->comment('e.g., completed, pending, rejected');
            $table->timestamps();

            $table->index('sale_id', 'sale_returns_sale_idx');
            $table->index('sale_item_id', 'sale_returns_item_idx');
            $table->index('product_id', 'sale_returns_product_idx');
            $table->index('processed_by_user_id', 'sale_returns_processed_by_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sale_returns');
    }
};