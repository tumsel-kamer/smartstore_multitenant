<?php

namespace App\Exports;

use App\Models\Product;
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

class ProductsExport implements 
    FromQuery, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    protected $category;
    protected $lowStock;

    public function __construct($category = null, $lowStock = false)
    {
        $this->category = $category;
        $this->lowStock = $lowStock;
    }

    public function query()
    {
        $query = Product::with(['category'])
            ->orderBy('name');

        // Filtre par catégorie
        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        // Filtre stock faible
        if ($this->lowStock) {
            $query->whereRaw('quantity_in_stock <= alert_quantity');
        }

        // Permissions
        $user = Auth::user();
        if (!$user->hasRole('super-admin')) {
            if (!$user->can('voir-tous-produits')) {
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
            'Catégorie',
            'Prix Achat',
            'Prix Vente',
            'Marge (%)',
            'Stock Actuel',
            'Seuil Alerte',
            'Unité',
            'Statut Stock',
            'Date Ajout',
        ];
    }

    public function map($product): array
    {
        $margin = $product->purchase_price > 0 
            ? (($product->selling_price - $product->purchase_price) / $product->purchase_price) * 100 
            : 0;

        $stockStatus = 'Normal';
        if ($product->quantity_in_stock == 0) {
            $stockStatus = 'Rupture';
        } elseif ($product->quantity_in_stock <= $product->alert_quantity) {
            $stockStatus = 'Stock Faible';
        }

        return [
            $product->product_code,
            $product->name,
            $product->category ? $product->category->name : 'Non catégorisé',
            number_format($product->purchase_price, 0, ',', ' ') . ' FCFA',
            number_format($product->selling_price, 0, ',', ' ') . ' FCFA',
            number_format($margin, 2, ',', ' ') . '%',
            $product->quantity_in_stock,
            $product->alert_quantity,
            $product->unit ?? 'Unité',
            $stockStatus,
            $product->created_at->format('d/m/Y'),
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
                    'startColor' => ['rgb' => 'F57C00'],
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
        return 'Produits';
    }
}