<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->nullable()->comment('e.g., ID, contract, invoice');
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();

            $table->index('customer_id', 'cust_docs_customer_idx');
            $table->index('user_id', 'cust_docs_user_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_documents');
    }
};