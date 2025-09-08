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
        Schema::create('role_resource_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role_name')->index();
            $table->string('resource')->index();
            $table->json('actions');
            $table->timestamps();

            $table->unique(['role_name', 'resource']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_resource_permissions');
    }
};