<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ================================================================
 * MIGRATION 5: Créer table store_settings pour paramètres avancés
 * ================================================================
 * Fichier: database/migrations/2024_01_15_000005_create_store_settings_table.php
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('key', 100); // Exemple: 'low_stock_threshold', 'auto_print_receipt'
            $table->text('value')->nullable();
            $table->string('type', 50)->default('string'); // string, boolean, integer, json
            $table->text('description')->nullable();
            $table->timestamps();

            // Un paramètre unique par magasin
            $table->unique(['store_id', 'key']);
            $table->index('store_id');
        });

        // Insérer des paramètres par défaut pour chaque magasin
        $stores = DB::table('stores')->get();
        
        $defaultSettings = [
            ['key' => 'low_stock_threshold', 'value' => '5', 'type' => 'integer', 'description' => 'Seuil de stock bas'],
            ['key' => 'auto_print_receipt', 'value' => 'false', 'type' => 'boolean', 'description' => 'Impression automatique des reçus'],
            ['key' => 'receipt_copies', 'value' => '1', 'type' => 'integer', 'description' => 'Nombre de copies de reçu'],
            ['key' => 'enable_barcode_scanner', 'value' => 'true', 'type' => 'boolean', 'description' => 'Activer le scanner de codes-barres'],
            ['key' => 'default_payment_method', 'value' => 'cash', 'type' => 'string', 'description' => 'Méthode de paiement par défaut'],
        ];

        foreach ($stores as $store) {
            foreach ($defaultSettings as $setting) {
                DB::table('store_settings')->insert([
                    'store_id' => $store->id,
                    'key' => $setting['key'],
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'description' => $setting['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};