<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerContact extends Model
{
    protected $fillable = [
        'customer_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'position',
        'is_primary',
        'status'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    // Relationship with customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}