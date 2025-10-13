<?php

namespace App\Exports;

use App\Models\Sale;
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

class SalesExport implements 
    FromQuery, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    /**
     * Query des ventes avec filtres
     */
    public function query()
    {
        $query = Sale::with(['customer', 'user'])
            ->orderBy('created_at', 'desc');

        // Filtres de dates
        if ($this->startDate) {
            $query->whereDate('sale_date', '>=', $this->startDate);
        }
        
        if ($this->endDate) {
            $query->whereDate('sale_date', '<=', $this->endDate);
        }

        // Filtre de statut
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // Appliquer les permissions utilisateur
        $user = Auth::user();
        if (!$user->hasRole('super-admin')) {
            if ($user->can('voir-toutes-ventes')) {
                // Voir toutes les ventes
            } elseif ($user->can('voir-ventes-boutique')) {
                $query->where('store_id', $user->store_id);
            } else {
                $query->where('user_id', $user->id);
            }
        }

        return $query;
    }

    /**
     * En-têtes des colonnes
     */
    public function headings(): array
    {
        return [
            'Numéro',
            'Date',
            'Client',
            'Montant Total',
            'Montant Payé',
            'Reste à Payer',
            'Mode Paiement',
            'Statut',
            'Vendeur',
            'Remarques',
            'Créé le',
        ];
    }

    /**
     * Formatage des données
     */
    public function map($sale): array
    {
        return [
            $sale->sale_number,
            $sale->sale_date->format('d/m/Y'),
            $sale->customer ? $sale->customer->name : 'Client Direct',
            number_format($sale->total_amount, 0, ',', ' ') . ' FCFA',
            number_format($sale->paid_amount, 0, ',', ' ') . ' FCFA',
            number_format($sale->remaining_amount, 0, ',', ' ') . ' FCFA',
            $this->getPaymentMethodLabel($sale->payment_method),
            $this->getStatusLabel($sale->status),
            $sale->user ? $sale->user->name : 'N/A',
            $sale->notes ?? '',
            $sale->created_at->format('d/m/Y H:i'),
        ];
    }

    /**
     * Styles du tableau
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style de l'en-tête
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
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

    /**
     * Titre de la feuille
     */
    public function title(): string
    {
        return 'Ventes';
    }

    /**
     * Libellé du mode de paiement
     */
    private function getPaymentMethodLabel($method): string
    {
        $methods = [
            'cash' => 'Espèces',
            'card' => 'Carte',
            'mobile_money' => 'Mobile Money',
            'bank_transfer' => 'Virement',
            'check' => 'Chèque',
            'credit' => 'Crédit',
            'mixed' => 'Mixte',
        ];

        return $methods[$method] ?? $method;
    }

    /**
     * Libellé du statut
     */
    private function getStatusLabel($status): string
    {
        $statuses = [
            'completed' => 'Complétée',
            'pending' => 'En attente',
            'cancelled' => 'Annulée',
            'partial' => 'Partielle',
        ];

        return $statuses[$status] ?? $status;
    }
}