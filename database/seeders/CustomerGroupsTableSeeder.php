<?php

namespace Database\Seeders;

use App\Models\CustomerGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerGroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clean the table first
        CustomerGroup::query()->delete();
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "customer_groups"');
        }

        // Using updateOrCreate to prevent duplicates if seeder is run multiple times.
        CustomerGroup::updateOrCreate(
            ['name' => 'Retail'], // The most basic group
            [
                'description' => 'Standard retail customers with no special discount.',
                'discount_percentage' => 0.00,
                'is_active' => true,
            ]
        );

        CustomerGroup::updateOrCreate(
            ['name' => 'Wholesale'],
            [
                'description' => 'Business customers who buy in bulk.',
                'discount_percentage' => 15.00,
                'is_active' => true,
            ]
        );

        CustomerGroup::updateOrCreate(
            ['name' => 'VIP'],
            [
                'description' => 'High-value customers with special perks and higher discounts.',
                'discount_percentage' => 25.00,
                'is_active' => true,
            ]
        );

        CustomerGroup::updateOrCreate(
            ['name' => 'Partenaires'],
            [
                'description' => 'Clients partenaires',
                'is_active' => true,
            ]
        );

        CustomerGroup::updateOrCreate(
            ['name' => 'Grossistes'],
            [
                'description' => 'Clients grossistes',
                'is_active' => true,
            ]
        );
    }
}
