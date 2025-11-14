<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // 1. Rôles et Permissions (doit être le premier)
            RolesTableSeeder::class,
            // 2. Utilisateurs (qui dépendent des rôles)
            UsersTableSeeder::class,
            
            // 3. Customer Groups before Customers
            CustomerGroupsTableSeeder::class,
            // 3. Le reste des données de base
            CustomersTableSeeder::class,
            CategoriesTableSeeder::class,
            CustomerDocumentsTableSeeder::class, // Add this line - depends on customers and users
            
            // Products BEFORE sales and quotes
            ProductsTableSeeder::class,

            // Then tables that reference products
            QuotesTableSeeder::class,

            // Sales
            SalesTableSeeder::class,

            // Sales Returns
            SaleReturnsTableSeeder::class,
            SaleReturnReasonsSeeder::class,

            // Receivables
            ReceivableTableSeeder::class,
            ReceivableReminderTableSeeder::class,
            
            // Expenses
            ExpenseCategoriesTableSeeder::class,
            ExpensesTableSeeder::class,
            
            // Banking
            BankAccountsTableSeeder::class,
            BankDepositsTableSeeder::class,
            BankDataSeeder::class,
              
            // Orders
            OrdersTableSeeder::class,
            OrderItemsTableSeeder::class, // Doit être après Orders et Products

            // System tables
            ActivitiesTableSeeder::class,
            InventoryMovementsTableSeeder::class,
            SuppliersTableSeeder::class,
            SystemNotificationsTableSeeder::class,
        ]);
    }
}