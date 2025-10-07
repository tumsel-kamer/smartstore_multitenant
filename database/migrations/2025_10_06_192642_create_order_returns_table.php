<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('quantity_returned');
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->string('reason');
            $table->string('condition')->nullable(); // like_new, damaged, defective
            $table->string('status')->default('pending'); // pending, approved, rejected, refunded
            $table->text('notes')->nullable();
            $table->timestamp('return_date')->useCurrent();
            $table->timestamps();

            $table->index(['order_id', 'product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_returns');
    }
};