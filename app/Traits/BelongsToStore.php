<?php

namespace App\Traits;

use App\Models\Store;

trait BelongsToStore
{
    /**
     * Boot du trait - Attribue automatiquement le store_id à la création
     */
    protected static function bootBelongsToStore()
    {    static::creating(function ($model) {
        if (auth()->check() && !$model->store_id) {
            $model->store_id = auth()->user()->store_id;
        }
    });
    }
    
    /**
     * Relation avec Store
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    /**
     * Scope pour récupérer uniquement les éléments du magasin courant
     */
    public function scopeCurrentStore($query)
    {
        if (auth()->check() && auth()->user()->store_id) {
            return $query->where('store_id', auth()->user()->store_id);
        }
        return $query;
    }
}