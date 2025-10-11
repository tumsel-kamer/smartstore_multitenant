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
            $table->string('reference')->unique()->comment('Référence unique pour la créance');
            
            // Clé étrangère vers le client
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            
            // Relation polymorphe vers la source (Vente, Commande, etc.)
            $table->morphs('sourceable');

            $table->decimal('total_amount', 15, 2)->comment('Montant total de la créance');
            $table->decimal('paid_amount', 15, 2)->default(0)->comment('Montant déjà payé');
            
            // Le solde est calculé automatiquement pour garantir la cohérence
            $table->decimal('balance', 15, 2)->storedAs('total_amount - paid_amount');

            $table->date('due_date')->comment('Date d\'échéance du paiement');
            $table->string('status')->default('unpaid')->comment('Statut: unpaid, partially_paid, paid, overdue');
            
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Pour une suppression logique (archivage)

            // Index pour améliorer les performances des requêtes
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
