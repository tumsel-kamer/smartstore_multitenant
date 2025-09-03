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
        Schema::create('sale_returns', function (Blueprint $table) {
            $table->id();
            // Link to the original sale and the specific item sold
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('sale_item_id')->constrained('sale_items')->onDelete('cascade');
            
            // Link to the product for easy access, as seen in your blade view
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            // Track who processed the return
            $table->foreignId('processed_by_user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->integer('quantity_returned')->comment('The quantity of this specific item being returned.');
            $table->decimal('refund_amount', 10, 2)->comment('The total amount refunded for this line item.');
            
            $table->text('reason')->nullable();
            $table->string('status')->default('completed')->comment('e.g., completed, pending, rejected');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_returns');
    }
};

