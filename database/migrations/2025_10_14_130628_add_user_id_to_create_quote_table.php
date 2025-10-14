<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quotes')) {
            Schema::create('quotes', function (Blueprint $table) {
                $table->id();
                $table->string('document_type')->comment('devis ou proforma');
                $table->string('reference')->unique();
                $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ← NOUVEAU
                $table->date('quote_date')->nullable();
                $table->date('valid_until')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->boolean('apply_tax')->default(true); // ← NOUVEAU pour TVA optionnelle
                $table->decimal('tax_amount', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->string('status')->default('draft');
                $table->softDeletes();
                $table->timestamps();

                // Index pour les requêtes fréquentes
                $table->index('status');
                $table->index('document_type');
                $table->index(['customer_id', 'user_id']);
            });
        } else {
            Schema::table('quotes', function (Blueprint $table) {
                if (!Schema::hasColumn('quotes', 'user_id')) {
                    $table->foreignId('user_id')->after('customer_id')->constrained('users')->onDelete('cascade');
                }
                if (!Schema::hasColumn('quotes', 'apply_tax')) {
                    $table->boolean('apply_tax')->after('subtotal')->default(true);
                }
                if (!Schema::hasIndex('quotes', 'quotes_customer_id_user_id_index')) {
                    $table->index(['customer_id', 'user_id']);
                }
            });
        }
    }


    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};