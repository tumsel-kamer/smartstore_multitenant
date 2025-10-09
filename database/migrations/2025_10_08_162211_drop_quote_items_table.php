<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropQuoteItemsTable extends Migration
{
    public function up()
    {
        // Vérifier si la table existe avant de la supprimer
        if (Schema::hasTable('quote_items')) {
            Schema::drop('quote_items');
        }
    }

    public function down()
    {
        // Recréer la table en cas de rollback (optionnel)
        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->timestamps();
        });
    }
}