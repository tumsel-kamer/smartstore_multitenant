<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'resource_type',
        'resource',
        'resource_id',
        'old_data',
        'new_data',
        'ip_address',
        'user_agent',
        'method',
        'url',
        'route',
        'status_code',
        'execution_time_ms',
        'session_id',
        'success',
        'timestamp',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'success' => 'boolean',
        'timestamp' => 'datetime',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes pour faciliter les recherches
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByResource($query, $resourceType, $resourceId = null)
    {
        $query = $query->where('resource_type', $resourceType);
        
        if ($resourceId) {
            $query->where('resource_id', $resourceId);
        }
        
        return $query;
    }

    public function scopeFailedAttempts($query)
    {
        return $query->where('success', false);
    }

    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('timestamp', [$startDate, $endDate]);
    }
}