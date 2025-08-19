<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomersExport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Customer::query();

        if (!empty($this->filters['search'])) {
            $query->where(function ($q) {
                $search = $this->filters['search'];
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['type'])) {
            $query->where('type', $this->filters['type']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['group'])) {
            $query->where('customer_group_id', $this->filters['group']);
        }

        return $query->get([
            'id', 'customer_code', 'first_name', 'last_name', 'company_name',
            'email', 'type', 'status', 'created_at'
        ]);
    }

    public function headings(): array
    {
        return [
            'ID', 'Code', 'First Name', 'Last Name', 'Company Name',
            'Email', 'Type', 'Status', 'Created At'
        ];
    }
}
