<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // Core tables first
            RolesTableSeeder::class,
            UsersTableSeeder::class,
            CategoriesTableSeeder::class,
            CustomerGroupsTableSeeder::class,
            CustomersTableSeeder::class, // Customers before customer documents
            CustomerDocumentsTableSeeder::class, // Add this line - depends on customers and users
            
            // Products BEFORE sales and quotes
            ProductsTableSeeder::class,

            // Then tables that reference products
            QuotesTableSeeder::class,

            // Sales
            SalesTableSeeder::class,
            SaleReturnsTableSeeder::class,
            
            // Expenses
            ExpenseCategoriesTableSeeder::class,
            ExpensesTableSeeder::class,
            
            // Roles & Permissions
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            
            // Banking
            BankAccountsTableSeeder::class,
            BankDepositsTableSeeder::class,
            
            // System tables
            //ActivitiesTableSeeder::class,
            InventoryMovementsTableSeeder::class,
            SystemNotificationsTableSeeder::class,
        ]);
    }
}