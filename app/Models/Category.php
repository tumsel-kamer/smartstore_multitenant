<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'parent_id' => 'integer',
        'level' => 'integer',
        'status' => 'string',
        'level' => 'integer',
    ];


    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (!empty($category->parent_id)) {
                $parent = self::find($category->parent_id);
                $category->level = $parent ? $parent->level + 1 : 0;
            } else {
                $category->level = 0;
            }
        });

        // Cascade delete children when a category is deleted.
        static::deleting(function (Category $category) {
            $category->descendants()->delete();
        });
    }

    /**
     * Get the parent category.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Get all children recursively.
     */
    public function descendants(): HasMany
    {
        return $this->children()->with('descendants');
    }

    /**
     * Boot method to auto-set level based on parent
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if ($category->parent_id) {
                $parent = self::find($category->parent_id);
                $category->level = $parent ? $parent->level + 1 : 2;
            } else {
                $category->level = 1;
            }
        });
    }

    /**
     * Get the child categories (subcategories).
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('name');
    }

    /**
     * Get the products for the category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }    
    
    /**
     * Get total products count including subcategories.
     */
    public function getTotalProductsCountAttribute(): int
    {
        $count = $this->products()->count();
        
        foreach ($this->children as $child) {
            $count += $child->total_products_count;
        }
        
        return $count;
    }

    /**
     * Get direct products count (only this category).
     */
    public function getDirectProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    /**
     * Check if category has children.
     */
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * Check if category is a parent (level 1).
     */
    public function isParent(): bool
    {
        return $this->level === 1 && $this->parent_id === null;
    }

    /**
     * Check if category is a child (level 2).
     */
    public function isChild(): bool
    {
        return $this->level === 2 && $this->parent_id !== null;
    }

    /**
     * Scope a query to only include parent categories.
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id')->orWhere('level', 1);
    }

    /**
     * Scope a query to only include child categories.
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id')->where('level', 2);
    }

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }    

    /**
     * Get breadcrumb path for the category.
     */
    public function getBreadcrumbAttribute(): string
    {
        if ($this->isParent()) {
            return $this->name;
        }
        
        return $this->parent ? $this->parent->name . ' > ' . $this->name : $this->name;
    }
}
