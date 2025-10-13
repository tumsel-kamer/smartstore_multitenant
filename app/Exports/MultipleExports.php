<?php

namespace App\Exports;

use App\Models\InventoryAdjustment;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Quote;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Customer;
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

// ========================================
// EXPORT VENTES
// ========================================
class SalesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $status;
    protected $startDate;
    protected $endDate;

    public function __construct($status = null, $startDate = null, $endDate = null)
    {
        $this->status = $status;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        $query = Sale::with(['customer', 'user'])
            ->orderBy('sale_date', 'desc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->startDate) {
            $query->whereDate('sale_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('sale_date', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'Date',
            'Client',
            'Montant Total',
            'Montant Payé',
            'Reste à Payer',
            'Statut',
            'Créé par',
            'Date Création',
        ];
    }

    public function map($sale): array
    {
        return [
            $sale->sale_number,
            $sale->sale_date->format('d/m/Y'),
            $sale->customer ? $sale->customer->name : 'N/A',
            number_format($sale->total_amount, 0, ',', ' ') . ' FCFA',
            number_format($sale->paid_amount, 0, ',', ' ') . ' FCFA',
            number_format($sale->remaining_amount, 0, ',', ' ') . ' FCFA',
            $this->getStatusLabel($sale->status),
            $sale->user ? $sale->user->name : 'N/A',
            $sale->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getStatusLabel($status): string
    {
        $statuses = [
            'draft' => 'Brouillon',
            'pending' => 'En attente',
            'confirmed' => 'Confirmée',
            'cancelled' => 'Annulée',
            'completed' => 'Complétée',
        ];
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4CAF50']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Ventes';
    }
}

// ========================================
// EXPORT RETOURS DE VENTES
// ========================================
class SaleReturnsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function query()
    {
        $query = SaleReturn::with(['sale', 'user'])
            ->orderBy('return_date', 'desc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Date',
            'Vente N°',
            'Quantité',
            'Montant',
            'Raison',
            'Statut',
            'Traité par',
            'Date Création',
        ];
    }

    public function map($return): array
    {
        return [
            $return->reference,
            $return->return_date->format('d/m/Y'),
            $return->sale ? $return->sale->sale_number : 'N/A',
            $return->quantity,
            number_format($return->amount, 0, ',', ' ') . ' FCFA',
            $return->reason ?? 'N/A',
            $this->getStatusLabel($return->status),
            $return->user ? $return->user->name : 'N/A',
            $return->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getStatusLabel($status): string
    {
        $statuses = [
            'pending' => 'En attente',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
            'processed' => 'Traitée',
        ];
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FF9800']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Retours Ventes';
    }
}

// ========================================
// EXPORT CLIENTS
// ========================================
class CustomersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $groupId;

    public function __construct($groupId = null)
    {
        $this->groupId = $groupId;
    }

    public function query()
    {
        $query = Customer::orderBy('name', 'asc');

        if ($this->groupId) {
            $query->where('customer_group_id', $this->groupId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Code',
            'Nom',
            'Contact',
            'Email',
            'Téléphone',
            'Adresse',
            'Solde',
            'Crédit Max',
            'Statut',
            'Date Inscription',
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->code,
            $customer->name,
            $customer->contact_person ?? 'N/A',
            $customer->email ?? 'N/A',
            $customer->phone ?? 'N/A',
            $customer->address ?? 'N/A',
            number_format($customer->balance, 0, ',', ' ') . ' FCFA',
            number_format($customer->credit_limit, 0, ',', ' ') . ' FCFA',
            $customer->is_active ? 'Actif' : 'Inactif',
            $customer->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2196F3']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Clients';
    }
}

// ========================================
// EXPORT PRODUITS
// ========================================
class ProductsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $categoryId;

    public function __construct($categoryId = null)
    {
        $this->categoryId = $categoryId;
    }

    public function query()
    {
        $query = Product::where('deleted_at', null)
            ->orderBy('name', 'asc');

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Code',
            'Nom',
            'Catégorie',
            'Quantité Stock',
            'Prix Achat',
            'Prix Vente',
            'Marge',
            'TVA (%)',
            'Statut',
            'Date Création',
        ];
    }

    public function map($product): array
    {
        $margin = $product->purchase_price > 0 
            ? (($product->selling_price - $product->purchase_price) / $product->purchase_price * 100)
            : 0;

        return [
            $product->code,
            $product->name,
            $product->category ? $product->category->name : 'N/A',
            $product->quantity_in_stock,
            number_format($product->purchase_price, 0, ',', ' ') . ' FCFA',
            number_format($product->selling_price, 0, ',', ' ') . ' FCFA',
            number_format($margin, 2, ',', ' ') . ' %',
            $product->tax_rate ?? '0',
            $product->is_active ? 'Actif' : 'Inactif',
            $product->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F44336']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Produits';
    }
}

// ========================================
// EXPORT INVENTAIRE
// ========================================
class InventoryExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $type;

    public function __construct($type = null)
    {
        $this->type = $type;
    }

    public function query()
    {
        $query = InventoryAdjustment::with(['product', 'user'])
            ->orderBy('adjustment_date', 'desc');

        if ($this->type) {
            $query->where('type', $this->type);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Date',
            'Produit',
            'Type',
            'Quantité',
            'Raison',
            'Utilisateur',
            'Créé le',
        ];
    }

    public function map($adjustment): array
    {
        return [
            $adjustment->reference,
            $adjustment->adjustment_date->format('d/m/Y'),
            $adjustment->product ? $adjustment->product->name : 'N/A',
            $this->getTypeLabel($adjustment->type),
            $adjustment->quantity,
            $adjustment->reason ?? 'N/A',
            $adjustment->user ? $adjustment->user->name : 'Système',
            $adjustment->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getTypeLabel($type): string
    {
        $types = [
            'addition' => 'Ajout',
            'subtraction' => 'Retrait',
            'damage' => 'Dommage',
            'loss' => 'Perte',
            'return' => 'Retour',
        ];
        return $types[$type] ?? $type;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '9C27B0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Ajustements Inventaire';
    }
}

// ========================================
// EXPORT DÉPENSES
// ========================================
class ExpensesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $category;
    protected $startDate;
    protected $endDate;

    public function __construct($category = null, $startDate = null, $endDate = null)
    {
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        $query = Expense::with(['category', 'user'])
            ->orderBy('expense_date', 'desc');

        if ($this->category) {
            $query->where('expense_category_id', $this->category);
        }

        if ($this->startDate) {
            $query->whereDate('expense_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('expense_date', '<=', $this->endDate);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Date',
            'Catégorie',
            'Description',
            'Montant',
            'Mode Paiement',
            'Enregistré par',
            'Date Création',
        ];
    }

    public function map($expense): array
    {
        return [
            $expense->reference,
            $expense->expense_date->format('d/m/Y'),
            $expense->category ? $expense->category->name : 'Non catégorisé',
            $expense->description ?? 'N/A',
            number_format($expense->amount, 0, ',', ' ') . ' FCFA',
            $this->getPaymentMethodLabel($expense->payment_method),
            $expense->user ? $expense->user->name : 'N/A',
            $expense->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getPaymentMethodLabel($method): string
    {
        $methods = [
            'cash' => 'Espèces',
            'card' => 'Carte',
            'mobile_money' => 'Mobile Money',
            'bank_transfer' => 'Virement',
            'check' => 'Chèque',
        ];
        return $methods[$method] ?? $method;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D32F2F']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Dépenses';
    }
}

// ========================================
// EXPORT COMMANDES
// ========================================
class OrdersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function query()
    {
        $query = Order::with(['supplier', 'user'])
            ->orderBy('order_date', 'desc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'Date',
            'Fournisseur',
            'Montant Total',
            'Montant Payé',
            'Reste à Payer',
            'Statut',
            'Créé par',
            'Date Création',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_number,
            $order->order_date->format('d/m/Y'),
            $order->supplier ? $order->supplier->name : 'N/A',
            number_format($order->total_amount, 0, ',', ' ') . ' FCFA',
            number_format($order->paid_amount, 0, ',', ' ') . ' FCFA',
            number_format($order->remaining_amount, 0, ',', ' ') . ' FCFA',
            $this->getStatusLabel($order->status),
            $order->user ? $order->user->name : 'N/A',
            $order->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getStatusLabel($status): string
    {
        $statuses = [
            'pending' => 'En attente',
            'confirmed' => 'Confirmée',
            'received' => 'Reçue',
            'cancelled' => 'Annulée',
        ];
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1976D2']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Commandes';
    }
}

// ========================================
// EXPORT DEVIS
// ========================================
class QuotesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function query()
    {
        $query = Quote::with(['customer', 'user'])
            ->orderBy('quote_date', 'desc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Numéro',
            'Date',
            'Client',
            'Montant',
            'Statut',
            'Validité',
            'Créé par',
            'Date Création',
        ];
    }

    public function map($quote): array
    {
        return [
            $quote->quote_number,
            $quote->quote_date->format('d/m/Y'),
            $quote->customer ? $quote->customer->name : 'N/A',
            number_format($quote->total_amount, 0, ',', ' ') . ' FCFA',
            $this->getStatusLabel($quote->status),
            $quote->valid_until ? $quote->valid_until->format('d/m/Y') : 'N/A',
            $quote->user ? $quote->user->name : 'N/A',
            $quote->created_at->format('d/m/Y H:i'),
        ];
    }

    private function getStatusLabel($status): string
    {
        $statuses = [
            'draft' => 'Brouillon',
            'sent' => 'Envoyé',
            'accepted' => 'Accepté',
            'rejected' => 'Rejeté',
            'expired' => 'Expiré',
        ];
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '00897B']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Devis';
    }
}

// ========================================
// EXPORT CRÉANCES
// ========================================
class ReceivablesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function query()
    {
        $query = Receivable::with(['customer', 'sale'])
            ->orderBy('due_date', 'asc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Client',
            'Vente N°',
            'Montant Dû',
            'Montant Payé',
            'Reste à Payer',
            'Date Échéance',
            'Statut',
            'Jours Retard',
        ];
    }

    public function map($receivable): array
    {
        $daysOverdue = $receivable->due_date->isPast() 
            ? now()->diffInDays($receivable->due_date) 
            : 0;

        return [
            $receivable->reference,
            $receivable->customer ? $receivable->customer->name : 'N/A',
            $receivable->sale ? $receivable->sale->sale_number : 'N/A',
            number_format($receivable->total_amount, 0, ',', ' ') . ' FCFA',
            number_format($receivable->paid_amount, 0, ',', ' ') . ' FCFA',
            number_format($receivable->remaining_amount, 0, ',', ' ') . ' FCFA',
            $receivable->due_date->format('d/m/Y'),
            $this->getStatusLabel($receivable->status),
            $daysOverdue > 0 ? $daysOverdue . ' jours' : '-',
        ];
    }

    private function getStatusLabel($status): string
    {
        $statuses = [
            'pending' => 'En attente',
            'partial' => 'Partielle',
            'paid' => 'Payée',
            'overdue' => 'En retard',
            'cancelled' => 'Annulée',
        ];
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E91E63']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
        ];
    }

    public function title(): string
    {
        return 'Créances';
    }
}