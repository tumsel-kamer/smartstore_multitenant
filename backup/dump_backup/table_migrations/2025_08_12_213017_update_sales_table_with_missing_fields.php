<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateSalesTableWithMissingFields extends Migration
{
    /**
     * Run the migrations.
     * This method adds the missing columns and modifies existing ones.
     */
    public function up(): void
    {
        // IMPORTANT: First, update any existing NULL timestamps to prevent errors
        // when making the columns non-nullable.
        DB::table('sales')->whereNull('created_at')->update(['created_at' => now()]);
        DB::table('sales')->whereNull('updated_at')->update(['updated_at' => now()]);

        Schema::table('sales', function (Blueprint $table) {
            // Add missing columns if they don't already exist.
            if (!Schema::hasColumn('sales', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null')->after('id');
            }
            if (!Schema::hasColumn('sales', 'notes')) {
                $table->text('notes')->nullable()->after('total_amount');
            }

            // Modify existing columns to match application logic.
            // Note: This requires the 'doctrine/dbal' package.
            $table->foreignId('customer_id')->nullable()->change(); // Allow guest sales
            $table->timestamp('created_at')->nullable(false)->useCurrent()->change();
            $table->timestamp('updated_at')->nullable(false)->useCurrent()->useCurrentOnUpdate()->change();
        });
    }

    /**
     * Reverse the migrations.
     * This method reverts the changes made in the up() method.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'notes']);

            $table->foreignId('customer_id')->nullable(false)->change();
            $table->timestamp('created_at')->nullable()->change();
            $table->timestamp('updated_at')->nullable()->change();
        });
    }
}

