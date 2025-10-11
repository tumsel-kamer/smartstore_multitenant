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
        Schema::create('receivable_payments', function (Blueprint $table) {
            $table->id();
            
            // Clé étrangère vers la créance
            $table->foreignId('receivable_id')->constrained('receivables')->onDelete('cascade');
            
            // Montant du paiement
            $table->decimal('amount', 15, 2)->comment('Montant du paiement');
            
            // Méthode de paiement
            $table->string('payment_method')->default('cash')->comment('Méthode: cash, bank_transfer, check, mobile_money, card, other');
            
            // Date du paiement
            $table->date('payment_date')->comment('Date du paiement effectué');
            
            // Référence de transaction
            $table->string('transaction_reference')->nullable()->unique()->comment('Numéro de transaction/chèque/virement');
            
            // Compte bancaire utilisé (optionnel - seulement si paiement par transfert/virement)
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->onDelete('set null')->comment('Compte bancaire (vide pour paiements en espèces)');
            
            // Notes/Commentaires
            $table->text('notes')->nullable()->comment('Notes sur le paiement');
            
            // Utilisateur qui a enregistré le paiement
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes(); // Pour une suppression logique
            
            // Index pour améliorer les performances
            $table->index('receivable_id');
            $table->index('payment_date');
            $table->index('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivable_payments');
    }
};