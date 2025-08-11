<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class Activity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'icon',
        'icon_color',
        'amount',
        'amount_color',
        'type',
        'related_id',
        'related_type',
        'user_id',
        'metadata'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'metadata' => 'array',
        'type' => ActivityType::class,
    ];

    /**
     * Get the user that performed this activity.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related model (polymorphic relationship)
     */
    public function related()
    {
        return $this->morphTo();
    }

    /**
     * Scope to get recent activities
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->latest()->limit($limit);
    }

    /**
     * Scope to filter by activity type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get formatted amount with color class
     */
    public function getFormattedAmountAttribute()
    {
        if (!$this->amount) {
            return null;
        }

        return [
            'value' => number_format($this->amount, 2, ',', ' ') . ' €',
            'color' => $this->amount_color ?? 'text-success'
        ];
    }

    /**
     * Get the icon with default fallback
     */
    public function getIconAttribute($value)
    {
        return $value ?? 'fas fa-info-circle';
    }

    /**
     * Get the icon color with default fallback
     */
    public function getIconColorAttribute($value)
    {
        return $value ?? '#6c757d';
    }

    /**
     * Record a new activity.
     *
     * @param  \App\Enums\ActivityType  $type
     * @param  \Illuminate\Database\Eloquent\Model|null  $relatedModel
     * @param  array<string, mixed>  $overrides
     * @return self
     */
    public static function record(ActivityType $type, ?Model $relatedModel = null, array $overrides = []): self
    {
        $metadata = $type->getMetadata();

        $data = [
            'title'        => $metadata['title'],
            'icon'         => $metadata['icon'],
            'icon_color'   => $metadata['color'],
            'type'         => $type,
            'user_id'      => Auth::id(),
        ];

        if ($relatedModel) {
            $data['related_id'] = $relatedModel->getKey();
            $data['related_type'] = $relatedModel->getMorphClass();
        }

        // Merge defaults with any overrides provided by the caller.
        // Overrides will take precedence.
        $attributes = array_merge($data, $overrides);

        return self::create($attributes);
    }
}