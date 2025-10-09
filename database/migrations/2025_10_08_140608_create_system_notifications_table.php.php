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
        Schema::create('system_notifications', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('message');
        $table->string('type'); // stock_alert, sale_created, system_update, etc.
        $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
        $table->string('related_type')->nullable(); // product, sale, user, etc.
        $table->unsignedBigInteger('related_id')->nullable();
        $table->string('action_url')->nullable();
        $table->boolean('is_read')->default(false);
        $table->timestamp('expires_at')->nullable();
        $table->timestamps();
        
        // Index pour les performances
        $table->index(['type', 'priority']);
        $table->index(['related_type', 'related_id']);
        $table->index('is_read');
        $table->index('expires_at');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_notifications');
    }
};
