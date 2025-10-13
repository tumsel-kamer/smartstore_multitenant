<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\Auth;

class CustomersExport implements 
    FromQuery, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    protected $group;
    protected $status;

    public function __construct($group = null, $status = null)
    {
        $this->group = $group;
        $this->status = $status;
    }

    public function query()
    {
        $query = Customer::with(['group', 'sales'])
            ->withCount('sales')
            ->withSum('sales', 'total_amount')
            ->orderBy('name');

        // Filtre par groupe
        if ($this->group) {
            $query->where('customer_group_id', $this->group);
        }

        // Filtre par statut
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // Permissions
        $user = Auth::user();
        if (!$user->hasRole('super-admin')) {
            if (!$user->can('voir-tous-clients')) {
                $query->where('store_id', $user->store_id);
            }
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Code',
            'Nom',
            'Email',
            'Téléphone',
            'Adresse',
            'Ville',
            'Groupe',
            'Statut',
            'Limite Crédit',
            'Crédit Utilisé',
            'Nb Ventes',
            'CA Total',
            'Date Inscription',
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->customer_code,
            $customer->name,
            $customer->email ?? 'N/A',
            $customer->phone ?? 'N/A',
            $customer->address ?? 'N/A',
            $customer->city ?? 'N/A',
            $customer->group ? $customer->group->name : 'Aucun',
            $customer->status === 'active' ? 'Actif' : 'Inactif',
            number_format($customer->credit_limit, 0, ',', ' ') . ' FCFA',
            number_format($customer->current_credit, 0, ',', ' ') . ' FCFA',
            $customer->sales_count ?? 0,
            number_format($customer->sales_sum_total_amount ?? 0, 0, ',', ' ') . ' FCFA',
            $customer->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2E7D32'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Clients';
    }
}