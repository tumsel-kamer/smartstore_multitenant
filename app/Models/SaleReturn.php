<?php

// App/Models/SaleReturn.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'sale_item_id', 
        'product_id',
        'processed_by_user_id',
        'quantity_returned',
        'refund_amount',
        'reason',
        'status'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'quantity_returned' => 'integer'
    ];

    // Relations
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItem()
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by_user_id');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'completed' => '<span class="badge bg-success">Terminé</span>',
            'pending' => '<span class="badge bg-warning">En attente</span>',
            'rejected' => '<span class="badge bg-danger">Rejeté</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>'
        };
    }
}