<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ================================================================
 * MIGRATION 4: Ajouter colonnes supplémentaires à la table stores
 * ================================================================
 * Fichier: database/migrations/2024_01_15_000004_enhance_stores_table.php
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            // Informations fiscales
            if (!Schema::hasColumn('stores', 'tax_rate')) {
                $table->decimal('tax_rate', 5, 2)->default(19.25)->after('phone');
            }
            
            if (!Schema::hasColumn('stores', 'tax_number')) {
                $table->string('tax_number')->nullable()->after('tax_rate');
            }
            
            if (!Schema::hasColumn('stores', 'registration_number')) {
                $table->string('registration_number')->nullable()->after('tax_number');
            }

            // Logo du magasin
            if (!Schema::hasColumn('stores', 'logo')) {
                $table->string('logo')->nullable()->after('registration_number');
            }

            // Devise
            if (!Schema::hasColumn('stores', 'currency')) {
                $table->string('currency', 3)->default('XAF')->after('logo');
            }
            
            if (!Schema::hasColumn('stores', 'currency_symbol')) {
                $table->string('currency_symbol', 10)->default('FCFA')->after('currency');
            }

            // Paramètres d'impression
            if (!Schema::hasColumn('stores', 'receipt_header')) {
                $table->text('receipt_header')->nullable()->after('currency_symbol');
            }
            
            if (!Schema::hasColumn('stores', 'receipt_footer')) {
                $table->text('receipt_footer')->nullable()->after('receipt_header');
            }

            // Statut actif/inactif
            if (!Schema::hasColumn('stores', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('receipt_footer');
            }

            // Timestamps si pas déjà présents
            if (!Schema::hasColumn('stores', 'created_at')) {
                $table->timestamps();
            }

            // Index pour recherche rapide
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $columns = [
                'tax_rate', 'tax_number', 'registration_number',
                'logo', 'currency', 'currency_symbol',
                'receipt_header', 'receipt_footer', 'is_active'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('stores', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};