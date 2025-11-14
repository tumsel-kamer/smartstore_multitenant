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
        // Ajouter la colonne method si elle n'existe pas déjà
        if (!Schema::hasColumn('bank_deposits', 'method')) {
            Schema::table('bank_deposits', function (Blueprint $table) {
                $table->string('method')->nullable()->after('deposit_date');
            });
        }
        
        // Supprimer deposit_method si elle existe encore
        if (Schema::hasColumn('bank_deposits', 'deposit_method')) {
            // D'abord copier les données
            DB::table('bank_deposits')
                ->whereNull('method')
                ->update(['method' => DB::raw('deposit_method')]);
            
            // Puis supprimer la colonne
            Schema::table('bank_deposits', function (Blueprint $table) {
                $table->dropColumn('deposit_method');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recréer deposit_method
        if (!Schema::hasColumn('bank_deposits', 'deposit_method')) {
            Schema::table('bank_deposits', function (Blueprint $table) {
                $table->string('deposit_method')->nullable()->after('deposit_date');
            });
        }
        
        // Supprimer method
        if (Schema::hasColumn('bank_deposits', 'method')) {
            Schema::table('bank_deposits', function (Blueprint $table) {
                $table->dropColumn('method');
            });
        }
    }
};