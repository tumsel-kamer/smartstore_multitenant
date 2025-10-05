<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quotes', function (Blueprint $table) {
            // Ajout des nouvelles colonnes si elles n'existent pas
            if (!Schema::hasColumn('quotes', 'quote_number')) {
                $table->string('quote_number')->unique()->after('id');
            }
            if (!Schema::hasColumn('quotes', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade')->after('quote_number');
            }
            if (!Schema::hasColumn('quotes', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('customer_id');
            }
            if (!Schema::hasColumn('quotes', 'quote_date')) {
                $table->date('quote_date')->after('user_id');
            }
            if (!Schema::hasColumn('quotes', 'valid_until')) {
                $table->date('valid_until')->nullable()->after('quote_date');
            }
            if (!Schema::hasColumn('quotes', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected', 'expired', 'converted'])->default('pending')->after('valid_until');
            }
            if (!Schema::hasColumn('quotes', 'subtotal_amount')) {
                $table->decimal('subtotal_amount', 12, 2)->default(0)->after('status');
            }
            if (!Schema::hasColumn('quotes', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal_amount');
            }
            if (!Schema::hasColumn('quotes', 'tax_amount')) {
                $table->decimal('tax_amount', 12, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('quotes', 'total_amount')) {
                $table->decimal('total_amount', 12, 2)->after('tax_amount');
            }
            if (!Schema::hasColumn('quotes', 'notes')) {
                $table->text('notes')->nullable()->after('total_amount');
            }
            if (!Schema::hasColumn('quotes', 'terms')) {
                $table->text('terms')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('quotes', 'payment_terms')) {
                $table->string('payment_terms')->nullable()->after('terms');
            }
            if (!Schema::hasColumn('quotes', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });

        // Ajout des index
        Schema::table('quotes', function (Blueprint $table) {
            // Vérifier si les index existent avant de les créer
            $indexes = Schema::getIndexes('quotes');
            $indexNames = collect($indexes)->pluck('name')->toArray();
            
            if (!in_array('quotes_status_quote_date_index', $indexNames)) {
                $table->index(['status', 'quote_date']);
            }
            if (!in_array('quotes_customer_id_quote_date_index', $indexNames)) {
                $table->index(['customer_id', 'quote_date']);
            }
        });
    }

    public function down()
    {
        Schema::table('quotes', function (Blueprint $table) {
            // Suppression des index
            $table->dropIndex(['status', 'quote_date']);
            $table->dropIndex(['customer_id', 'quote_date']);
            
            // Suppression des colonnes
            $table->dropColumn([
                'quote_number',
                'customer_id',
                'user_id',
                'quote_date',
                'valid_until',
                'status',
                'subtotal_amount',
                'discount_amount',
                'tax_amount',
                'total_amount',
                'notes',
                'terms',
                'payment_terms',
                'deleted_at'
            ]);
        });
    }
};