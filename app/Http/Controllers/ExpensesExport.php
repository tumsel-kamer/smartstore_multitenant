<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExpensesExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['expenses'])->map(function ($expense) {
            return [
                $expense->expense_date,
                $expense->expenseCategory->name,
                $expense->amount,
                $expense->description,
                $expense->payment_method,
                $expense->receipt_number,
                $expense->vendor_name,
                $expense->notes,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date', 'Category', 'Amount', 'Description', 'Payment Method', 'Receipt Number', 'Vendor Name', 'Notes'
        ];
    }

     public function styles(Worksheet $sheet)
    {
        return [];
    }
}