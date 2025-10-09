<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Supprimer la table incorrecte si elle existe
        if (Schema::hasTable('quote_items')) {
            Schema::dropIfExists('quote_items');
        }

        // Recréer la table avec la bonne structure
        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
            
            $table->index('quote_id');
            $table->index('product_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('quote_items');
    }
};