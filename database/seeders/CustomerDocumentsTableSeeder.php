<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerDocumentsTableSeeder extends Seeder
{
    public function run()
    {
        // Get existing customers and users
        $customerIds = DB::table('customers')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        if (empty($customerIds) || empty($userIds)) {
            $this->command->warn('No customers or users found. Skipping customer documents.');
            return;
        }

        $customerDocuments = [];

        // Create sample documents for the first customer
        if (isset($customerIds[0]) && isset($userIds[0])) {
            $customerDocuments[] = [
                'customer_id' => $customerIds[0],
                'user_id' => $userIds[0],
                'uploaded_by' => $userIds[0],
                'type' => 'ID',
                'title' => 'National ID Card',
                'file_path' => 'documents/customer_' . $customerIds[0] . '/id_card.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Create another document for the first customer
        if (isset($customerIds[0]) && isset($userIds[0])) {
            $customerDocuments[] = [
                'customer_id' => $customerIds[0],
                'user_id' => $userIds[0],
                'uploaded_by' => $userIds[0],
                'type' => 'contract',
                'title' => 'Sales Agreement',
                'file_path' => 'documents/customer_' . $customerIds[0] . '/contract.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Create document for second customer if exists
        if (count($customerIds) > 1 && isset($userIds[0])) {
            $customerDocuments[] = [
                'customer_id' => $customerIds[1],
                'user_id' => $userIds[0],
                'uploaded_by' => $userIds[0],
                'type' => 'invoice',
                'title' => 'Invoice 001',
                'file_path' => 'documents/customer_' . $customerIds[1] . '/invoice_001.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($customerDocuments)) {
            DB::table('customer_documents')->insertOrIgnore($customerDocuments);
            $this->command->info('Created ' . count($customerDocuments) . ' customer documents.');
        }
    }
}