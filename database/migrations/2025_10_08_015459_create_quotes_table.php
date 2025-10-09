<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Supprimer la table incorrecte si elle existe
        if (Schema::hasTable('quotes')) {
            Schema::dropIfExists('quotes');
        }

        // Recréer la table avec la bonne structure
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->enum('document_type', ['devis', 'proforma'])->default('devis');
            $table->string('reference')->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('quote_date');
            $table->date('valid_until');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->enum('status', ['draft', 'sent', 'accepted', 'rejected', 'expired', 'converted'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('reference');
            $table->index('customer_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('document_type');
            $table->index('quote_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('quotes');
    }
};