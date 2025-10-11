<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Exception; // Add this import

class OrderItem extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];

    protected $table = 'order_items';

    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'unit_price', 
        'total_price',
        'notes'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];
    
    /**
     * Relation : un item appartient à une commande
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Custom static method to create order items with auto-calculation
     */
    public static function createWithAutoPrice($data)
    {
        // Ensure unit_price is set from product if not provided
        if (!isset($data['unit_price']) && isset($data['product_id'])) {
            $product = Product::find($data['product_id']);
            if ($product) {
                $data['unit_price'] = $product->selling_price;
            }
        }
        
        // Ensure total_price is calculated
        if (isset($data['unit_price']) && isset($data['quantity'])) {
            $data['total_price'] = $data['unit_price'] * $data['quantity'];
        }
        
        // Check if required fields are set
        if (!isset($data['unit_price'])) {
            throw new Exception("unit_price is required and could not be auto-filled from product");
        }
        
        if (!isset($data['total_price'])) {
            throw new Exception("total_price is required and could not be calculated");
        }
        
        return static::create($data);
    }
}