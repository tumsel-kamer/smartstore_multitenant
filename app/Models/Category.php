<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'status',
        'parent_id',
        'level'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'parent_id' => 'integer',
        'level' => 'integer',
    ];

    /**
     * Get the products for the category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the parent category.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Get the children categories.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Get all descendants recursively.
     */
    public function descendants(): HasMany
    {
        return $this->children()->descendants();
    }

    /**
     * Check if category has children.
     */
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get full category path (Ex: LAPTOP HP > HP ProBook50)
     */
    public function getFullCategoryPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent; // Access the parent relationship directly

        // Loop through parents until no parent is found
        // Use a temporary variable to avoid re-querying the relationship in each iteration
        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent; // Access the parent of the current parent
        }

        return implode(' > ', $path);
    }

    /**
     * Count products including from subcategories.
     */
    public function getTotalProductsCountAttribute(): int
    {
        $count = $this->products()->count();

        foreach($this->children() as $child) {
            $count += $child->total_products_count;
        }

        return $count;
    }

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include parent categories.
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include children categories.
     */
    public function scopeChildren($query)
    {
        return $query->where('parent_id');
    }

    /**
     * Scope a query to only include inactive categories.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    
}
