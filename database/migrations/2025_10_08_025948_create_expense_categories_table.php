<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('color')->nullable()->default('#3B82F6'); // Couleur pour l'UI
            $table->integer('sort_order')->default(0); // Ordre d'affichage
            $table->timestamps();
            $table->softDeletes(); // Colonne deleted_at pour SoftDeletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('expense_categories');
    }
};