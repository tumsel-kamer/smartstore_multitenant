<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\Auth;

class CustomersExport implements 
    FromQuery, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    ShouldAutoSize,
    WithTitle,
    WithEvents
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
            $customer->credit_limit, // Nombre brut pour Excel
            $customer->current_credit, // Nombre brut pour Excel
            $customer->sales_count ?? 0,
            $customer->sales_sum_total_amount ?? 0, // Nombre brut pour Excel
            $customer->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        
        // Format nombres pour les colonnes monétaires
        $sheet->getStyle('I2:J' . $lastRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');
            
        $sheet->getStyle('L2:L' . $lastRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');
        
        return [
            // Style de l'en-tête
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 11,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2E7D32']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
            
            // Style des données
            "A2:M{$lastRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
            ],
            
            // Alignement des montants à droite
            "I2:L{$lastRow}" => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            
            // Style pour les montants
            "I2:J{$lastRow}" => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '2E7D32'],
                ],
            ],
            
            "L2:L{$lastRow}" => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '2E7D32'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Clients';
    }

    /**
     * Ajouter des statistiques en bas
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $lastRow = $event->sheet->getHighestRow();
                $totalRow = $lastRow + 2;
                
                // Ajouter les statistiques
                $event->sheet->setCellValue('H' . $totalRow, 'STATISTIQUES:');
                $event->sheet->setCellValue('I' . $totalRow, '=SUM(I2:I' . $lastRow . ')');
                $event->sheet->setCellValue('J' . $totalRow, '=SUM(J2:J' . $lastRow . ')');
                $event->sheet->setCellValue('K' . $totalRow, '=SUM(K2:K' . $lastRow . ')');
                $event->sheet->setCellValue('L' . $totalRow, '=SUM(L2:L' . $lastRow . ')');
                
                // Formater la ligne de total
                $event->sheet->getStyle('H' . $totalRow . ':L' . $totalRow)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '2E7D32']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    ],
                ]);
                
                // Format nombre pour les totaux
                $event->sheet->getStyle('I' . $totalRow . ':L' . $totalRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            },
        ];
    }
}