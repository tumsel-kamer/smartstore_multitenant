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
        if (!Schema::hasTable('inventory_adjustments')) {
            Schema::create('inventory_adjustments', function (Blueprint $table) {
                $table->id();
                $table->string('reference')->unique();
                $table->enum('type', ['increase', 'decrease', 'correction']);
                $table->string('reason');
                $table->text('notes')->nullable();
                $table->enum('status', ['pending', 'approved', 'cancelled'])->default('pending');
                $table->unsignedBigInteger('user_id'); // User who created
                $table->unsignedBigInteger('approved_by')->nullable(); // User who approved
                $table->timestamp('approved_at')->nullable();
                $table->integer('total_items')->default(0);
                $table->timestamps();
                $table->softDeletes();
                
                // Indexes for better performance
                $table->index(['status', 'type']);
                $table->index(['created_at', 'status']);
                $table->index('reference');
                $table->index('user_id');
                $table->index('approved_by');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
    }
};