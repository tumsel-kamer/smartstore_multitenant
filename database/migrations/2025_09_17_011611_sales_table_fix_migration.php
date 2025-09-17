<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sales', function (Blueprint $table) {
            // Ajouter les colonnes manquantes si elles n'existent pas
            if (!Schema::hasColumn('sales', 'subtotal_amount')) {
                $table->decimal('subtotal_amount', 12, 2)->default(0)->after('total_amount');
            }
            if (!Schema::hasColumn('sales', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal_amount');
            }
            if (!Schema::hasColumn('sales', 'tax_amount')) {
                $table->decimal('tax_amount', 12, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('sales', 'payment_method')) {
                $table->string('payment_method')->default('cash')->after('tax_amount');
            }
            if (!Schema::hasColumn('sales', 'status')) {
                $table->string('status')->default('pending')->after('payment_method');
            }
            if (!Schema::hasColumn('sales', 'reference')) {
                $table->string('reference')->nullable()->after('status');
            }

            // Ou renommer les colonnes existantes si elles ont d'autres noms
            // if (Schema::hasColumn('sales', 'subtotal') && !Schema::hasColumn('sales', 'subtotal_amount')) {
            //     $table->renameColumn('subtotal', 'subtotal_amount');
            // }
            // if (Schema::hasColumn('sales', 'discount') && !Schema::hasColumn('sales', 'discount_amount')) {
            //     $table->renameColumn('discount', 'discount_amount');
            // }
            // if (Schema::hasColumn('sales', 'tax') && !Schema::hasColumn('sales', 'tax_amount')) {
            //     $table->renameColumn('tax', 'tax_amount');
            // }
        });
    }

    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            // Supprimer les colonnes ajoutées
            $table->dropColumn(['subtotal_amount', 'discount_amount', 'tax_amount','payment_method','status','reference']);
            
            // Ou restaurer les anciens noms si vous avez renommé
            // $table->renameColumn('subtotal_amount', 'subtotal');
            // $table->renameColumn('discount_amount', 'discount');
            // $table->renameColumn('tax_amount', 'tax');
        });
    }
};
