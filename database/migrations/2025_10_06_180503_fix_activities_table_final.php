<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check what columns already exist
        $existingColumns = Schema::getColumnListing('activities');
        
        // Define the columns we need to add
        $columnsToAdd = [
            'type' => ['type' => 'string', 'after' => 'title', 'nullable' => false],
            'user_id' => ['type' => 'unsignedBigInteger', 'after' => 'type', 'nullable' => true],
            'related_id' => ['type' => 'unsignedBigInteger', 'after' => 'user_id', 'nullable' => true],
            'related_type' => ['type' => 'string', 'after' => 'related_id', 'nullable' => true],
            'description' => ['type' => 'text', 'after' => 'related_type', 'nullable' => true],
        ];

        // Add missing columns
        foreach ($columnsToAdd as $columnName => $options) {
            if (!in_array($columnName, $existingColumns)) {
                Schema::table('activities', function (Blueprint $table) use ($columnName, $options) {
                    if ($options['type'] === 'string') {
                        $column = $table->string($columnName)->after($options['after']);
                    } elseif ($options['type'] === 'unsignedBigInteger') {
                        $column = $table->unsignedBigInteger($columnName)->after($options['after']);
                    } elseif ($options['type'] === 'text') {
                        $column = $table->text($columnName)->after($options['after']);
                    }
                    
                    if (isset($options['nullable']) && $options['nullable']) {
                        $column->nullable();
                    }
                });
            }
        }

        // Make existing columns nullable if needed
        $columnsToMakeNullable = ['icon', 'icon_color', 'amount', 'amount_color'];
        foreach ($columnsToMakeNullable as $column) {
            if (in_array($column, $existingColumns)) {
                Schema::table('activities', function (Blueprint $table) use ($column) {
                    $table->string($column)->nullable()->change();
                });
            }
        }

        // Add foreign key for user_id if it exists
        if (in_array('user_id', Schema::getColumnListing('activities')) && Schema::hasTable('users')) {
            try {
                Schema::table('activities', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist, ignore the error
            }
        }
    }

    public function down(): void
    {
        // Safe rollback - only remove what we added
        Schema::table('activities', function (Blueprint $table) {
            $columnsToRemove = ['type', 'user_id', 'related_id', 'related_type', 'description'];
            
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('activities', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Remove foreign key if it exists
            if (Schema::hasColumn('activities', 'user_id')) {
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, ignore the error
                }
            }
        });
    }
};