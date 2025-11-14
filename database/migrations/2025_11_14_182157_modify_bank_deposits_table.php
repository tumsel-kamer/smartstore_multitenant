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
        Schema::table('bank_deposits', function (Blueprint $table) {
            // Modifier user_id pour le rendre nullable
            $table->foreignId('user_id')->nullable()->change();
            
            // Ajouter les colonnes manquantes
            // $table->string('method')->nullable()->after('deposit_method');
            // $table->string('proof_document')->nullable()->after('attachment');
            // $table->foreignId('deposited_by')->nullable()->after('user_id')->constrained('users')->onDelete('set null');
            // $table->foreignId('verified_by')->nullable()->after('deposited_by')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_deposits', function (Blueprint $table) {
            // Remettre user_id en NOT NULL
            $table->foreignId('user_id')->nullable(false)->change();
            
            // Supprimer les colonnes ajoutées
            $table->dropForeign(['deposited_by']);
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['method', 'proof_document', 'deposited_by', 'verified_by']);
        });
    }
};