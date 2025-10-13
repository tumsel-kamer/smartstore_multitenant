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
        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
            
            // Références
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            
            // Informations financières
            $table->decimal('total_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('remaining_amount', 12, 2);
            
            // Dates
            $table->date('issue_date');
            $table->date('due_date');
            
            // Détails
            $table->string('reference')->unique();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            
            // Statut
            $table->enum('status', ['pending', 'partial', 'paid', 'overdue', 'cancelled'])->default('pending');
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour les requêtes
            $table->index('customer_id');
            $table->index('sale_id');
            $table->index('created_by');
            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivables');
    }
};