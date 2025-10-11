<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Cette migration ajoute les colonnes nécessaires pour lier
     * la table payments au système de suivi de créances (receivables)
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Ajouter une référence à la créance (nullable car certains paiements peuvent être génériques)
            $table->foreignId('receivable_id')
                ->nullable()
                ->constrained('receivables')
                ->onDelete('set null')
                ->comment('Lien vers la créance payée');

            // Type de paiement pour distinguer différentes catégories
            $table->string('payment_type')
                ->default('sale_payment')
                ->comment('Type: sale_payment, order_payment, general_payment');

            // Numéro de transaction/référence (unique pour tracer les paiements)
            $table->string('transaction_reference')
                ->nullable()
                ->unique()
                ->comment('Numéro de transaction/chèque/virement');

            // Compte bancaire utilisé (si paiement bancaire)
            $table->foreignId('bank_account_id')
                ->nullable()
                ->constrained('bank_accounts')
                ->onDelete('set null')
                ->comment('Compte bancaire utilisé (vide pour paiements en espèces)');

            // Relation polymorphe vers la source (Vente, Commande, etc.)
            $table->nullableMorphs('source');
            
            // Statut du paiement pour mieux suivre
            $table->string('payment_status')
                ->default('completed')
                ->comment('Statut: pending, completed, failed, cancelled');

            // Indice pour améliorer les requêtes
            $table->index('receivable_id');
            $table->index('payment_status');
            $table->index('payment_date');
            $table->index('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Supprimer les clés étrangères d'abord
            $table->dropForeignKeyIfExists('payments_receivable_id_foreign');
            $table->dropForeignKeyIfExists('payments_bank_account_id_foreign');

            // Supprimer les colonnes avec les indices
            $table->dropColumn([
                'receivable_id',
                'payment_type',
                'transaction_reference',
                'bank_account_id',
                'source_type',
                'source_id',
                'payment_status',
            ]);
        });
    }
};