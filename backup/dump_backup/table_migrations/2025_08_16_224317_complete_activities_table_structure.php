<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'icon',
        'icon_color',
        'type',
        'user_id',
        'related_id',
        'related_type',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur qui a créé l'activité
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation polymorphe avec l'entité liée (Product, Sale, etc.)
     */
    public function related(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope pour filtrer par type d'activité
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les activités récentes
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Accessor pour formater la métadata
     */
    public function getFormattedMetadataAttribute(): ?string
    {
        if (!$this->metadata) {
            return null;
        }

        // Exemple de formatage selon le type
        switch ($this->type) {
            case 'stock_update':
                $meta = $this->metadata;
                return "Stock: {$meta['old_stock']} → {$meta['new_stock']} (Δ{$meta['difference']})";
            
            case 'sale_created':
                $meta = $this->metadata;
                return "Montant: {$meta['amount']} - Statut: {$meta['status']}";
            
            default:
                return json_encode($this->metadata);
        }
    }
}