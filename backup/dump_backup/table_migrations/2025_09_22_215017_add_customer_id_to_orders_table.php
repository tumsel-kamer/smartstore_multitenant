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
        Schema::table('orders', function (Blueprint $table) {
            // Add customer_id column after order_id
            $table->unsignedBigInteger('customer_id')->nullable()->after('order_id');
            
            // Add foreign key constraint
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            
            // Add index for performance
            $table->index(['customer_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['customer_id']);
            
            // Drop the index
            $table->dropIndex(['customer_id', 'created_at']);
            
            // Drop the column
            $table->dropColumn('customer_id');
        });
    }
};