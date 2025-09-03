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
        Schema::table('customers', function (Blueprint $table) {
            // Add missing columns from your model
            $table->string('customer_code')->unique()->after('id');
            $table->enum('type', ['individual', 'company'])->after('customer_code');
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('company_name')->nullable()->after('last_name');
            $table->string('mobile', 20)->nullable()->after('phone');
            $table->text('address')->nullable()->after('mobile');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('postal_code', 20)->nullable()->after('city');
            $table->string('country', 100)->nullable()->after('postal_code');
            $table->string('tax_number', 50)->nullable()->after('country');
            $table->string('website')->nullable()->after('tax_number');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active')->after('website');
            $table->unsignedBigInteger('customer_group_id')->nullable()->after('status');
            $table->decimal('credit_limit', 12, 2)->default(0)->after('customer_group_id');
            $table->decimal('current_balance', 12, 2)->default(0)->after('credit_limit');
            $table->integer('payment_terms')->default(30)->after('current_balance');
            $table->text('notes')->nullable()->after('payment_terms');
            $table->json('custom_fields')->nullable()->after('notes');
            $table->timestamp('last_contact_at')->nullable()->after('custom_fields');
            $table->unsignedBigInteger('assigned_to')->nullable()->after('last_contact_at');

            // Modify existing columns
            $table->string('email')->nullable()->unique()->change();
            $table->string('phone', 20)->nullable()->change();
            
            // Add indexes for better performance
            $table->index(['type', 'status']);
            $table->index('customer_group_id');
            $table->index('assigned_to');
            $table->index('status');
            $table->index('last_contact_at');

            // Add foreign key constraints
            $table->foreign('customer_group_id')->references('id')->on('customer_groups')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['customer_group_id']);
            $table->dropForeign(['assigned_to']);
            
            // Drop indexes
            $table->dropIndex(['type', 'status']);
            $table->dropIndex(['customer_group_id']);
            $table->dropIndex(['assigned_to']);
            $table->dropIndex(['status']);
            $table->dropIndex(['last_contact_at']);
            
            // Drop added columns
            $table->dropColumn([
                'customer_code',
                'type',
                'first_name',
                'last_name',
                'company_name',
                'mobile',
                'address',
                'city',
                'postal_code',
                'country',
                'tax_number',
                'website',
                'status',
                'customer_group_id',
                'credit_limit',
                'current_balance',
                'payment_terms',
                'notes',
                'custom_fields',
                'last_contact_at',
                'assigned_to'
            ]);
            
            // Revert email and phone columns to original state
            $table->string('email')->nullable(false)->change();
            $table->string('phone')->nullable()->change();
        });
    }
};
