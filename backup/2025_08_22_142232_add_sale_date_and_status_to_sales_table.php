<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Enums\SaleStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Add sale_date, initially nullable to allow for existing rows
            $table->date('sale_date')->nullable()->after('user_id');
            
            // Add status column with a default value from our Enum
            $table->string('status')->default(SaleStatus::Completed->value)->after('notes');
        });

        // Populate sale_date for existing records using their creation date.
        // This ensures no null values exist before making the column non-nullable.
        DB::table('sales')->whereNull('sale_date')->update(['sale_date' => DB::raw('DATE(created_at)')]);

        // Now that all rows have a value, make the sale_date column non-nullable
        Schema::table('sales', function (Blueprint $table) {
            $table->date('sale_date')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['sale_date', 'status']);
        });
    }
};
