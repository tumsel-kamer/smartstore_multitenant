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
        Schema::table('sale_returns', function (Blueprint $table) {
            // Rename 'order_id' to 'sale_id' to match the POS context and Eloquent conventions.
            if (Schema::hasColumn('sale_returns', 'order_id')) {
                $table->renameColumn('order_id', 'sale_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_returns', function (Blueprint $table) {
            // Allow the migration to be reversed.
            $table->renameColumn('sale_id', 'order_id');
        });
    }
};