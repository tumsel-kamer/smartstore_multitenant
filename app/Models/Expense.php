<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\BelongsToStore;
use App\Models\Scopes\StoreScope;
use Illuminate\Support\Facades\Auth;

class Expense extends Model
{
    use HasFactory, SoftDeletes, BelongsToStore;

    protected $fillable = [
        'store_id',
        'user_id',
        'expense_category_id',
        'reference',
        'amount',
        'description',
        'expense_date',
        'payment_method',
        'receipt_number',
        'vendor_name',
        'status',
        'is_recurring',
        'recurring_frequency',
        'tags',
        'notes',
        'proof_document',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'is_recurring' => 'boolean',
        'tags' => 'array',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function boot(): void
    {
        parent::boot();
        
        static::addGlobalScope(new StoreScope);

        // Automatically set the user_id when creating a new expense.
        static::creating(function ($expense) {
            if (Auth::check() && !$expense->user_id) {
                $expense->user_id = Auth::id();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the category that the expense belongs to.
     */
    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /**
     * @deprecated Use expenseCategory() instead.
     */
    public function category(): BelongsTo
    {
        return $this->expenseCategory();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope a query to only include expenses for the current authenticated user.
     */
    public function scopeForCurrentUser($query)
    {
        return $query->where('user_id', auth()->id());
    }

    /**
     * Scope a query to only include expenses within a given period.
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('expense_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include recurring expenses.
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope a query to only include expenses for a specific category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('expense_category_id', $categoryId);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Get the formatted amount attribute.
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' FCFA';
    }

    /**
     * Get the category name attribute.
     */
    public function getCategoryNameAttribute(): string
    {
        return $this->expenseCategory?->name ?? 'Sans catégorie';
    }

    /**
     * Vérifier si la dépense est récente (moins de 7 jours)
     */
    public function isRecent(): bool
    {
        return $this->expense_date && $this->expense_date >= now()->subDays(7);
    }
}