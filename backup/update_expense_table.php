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
        Schema::table('expenses', function (Blueprint $table) {
            // Renommer la colonne date en expense_date si elle existe
            if (Schema::hasColumn('expenses', 'date')) {
                $table->renameColumn('date', 'expense_date');
            } else {
                $table->date('expense_date');
            }
            
            // Ajouter la nouvelle relation avec expense_categories
            $table->unsignedBigInteger('expense_category_id')->nullable()->after('id');
            
            // Ajouter les nouveaux champs
            $table->string('payment_method')->nullable()->after('description'); // cash, credit_card, debit_card, bank_transfer, check
            $table->string('receipt_number')->nullable()->after('payment_method');
            $table->string('vendor_name')->nullable()->after('receipt_number');
            $table->boolean('is_recurring')->default(false)->after('vendor_name');
            $table->enum('recurring_frequency', ['daily', 'weekly', 'monthly', 'yearly'])->nullable()->after('is_recurring');
            $table->json('tags')->nullable()->after('recurring_frequency');
            $table->text('notes')->nullable()->after('tags');
            $table->softDeletes()->after('updated_at');
            
            // Ajouter la contrainte de clé étrangère
            $table->foreign('expense_category_id')->references('id')->on('expense_categories')->onDelete('set null');
            
            // Index pour les requêtes fréquentes
            $table->index(['expense_date']);
            $table->index(['expense_category_id']);
            $table->index(['is_recurring']);
            $table->index(['payment_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Supprimer la clé étrangère
            $table->dropForeign(['expense_category_id']);
            
            // Supprimer les nouveaux champs
            $table->dropColumn([
                'expense_category_id',
                'payment_method',
                'receipt_number', 
                'vendor_name',
                'is_recurring',
                'recurring_frequency',
                'tags',
                'notes',
                'deleted_at'
            ]);
            
            // Renommer expense_date en date si nécessaire
            if (Schema::hasColumn('expenses', 'expense_date')) {
                $table->renameColumn('expense_date', 'date');
            }
        });
    }
};