<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ExpensesExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping,
    ShouldAutoSize, 
    WithStyles,
    WithTitle,
    WithEvents
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['expenses']);
    }

    public function map($expense): array
    {
        return [
            $expense->expense_date ? \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') : '',
            $expense->category->name ?? 'N/A',
            $expense->amount, // Nombre brut pour Excel
            $expense->description ?? '',
            $this->getPaymentMethodLabel($expense->payment_method),
            $expense->reference ?? '',
            $expense->notes ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Date',
            'Catégorie',
            'Montant (FCFA)',
            'Description',
            'Mode de paiement',
            'Référence',
            'Notes'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        
        // Définir le style des nombres pour la colonne Montant
        $sheet->getStyle('C2:C' . $lastRow)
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
                    'startColor' => ['rgb' => '0066CC']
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
            "A2:G{$lastRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
            ],
            
            // Alignement des montants à droite
            "C2:C{$lastRow}" => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '0066CC'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Dépenses';
    }

    /**
     * Ajouter une ligne de total
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $lastRow = $event->sheet->getHighestRow();
                $totalRow = $lastRow + 2;
                
                // Ajouter le texte "TOTAL"
                $event->sheet->setCellValue('B' . $totalRow, 'TOTAL GÉNÉRAL:');
                
                // Ajouter la formule de somme
                $event->sheet->setCellValue('C' . $totalRow, '=SUM(C2:C' . $lastRow . ')');
                
                // Formater la ligne de total
                $event->sheet->getStyle('B' . $totalRow . ':C' . $totalRow)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0066CC']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    ],
                ]);
                
                // Format nombre pour le total
                $event->sheet->getStyle('C' . $totalRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            },
        ];
    }

    /**
     * Traduire les méthodes de paiement
     */
    private function getPaymentMethodLabel($method): string
    {
        $methods = [
            'cash' => 'Espèces',
            'card' => 'Carte bancaire',
            'check' => 'Chèque',
            'bank_transfer' => 'Virement bancaire',
            'mobile_money' => 'Mobile Money',
        ];

        return $methods[$method] ?? ($method ?: '-');
    }
}