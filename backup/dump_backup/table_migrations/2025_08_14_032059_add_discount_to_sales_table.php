<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Store the total before discount
            $table->decimal('subtotal', 15, 2)->after('user_id')->default(0);
            // Store the discount percentage applied
            $table->decimal('discount_percentage', 5, 2)->default(0)->after('subtotal');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount_percentage']);
        });
    }
};
