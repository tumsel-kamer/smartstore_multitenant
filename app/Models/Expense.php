<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'expense_category_id',
        'amount',
        'description',
        'expense_date',
        'payment_method',
        'receipt_number',
        'vendor_name',
        'is_recurring',
        'recurring_frequency',
        'tags',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'is_recurring' => 'boolean',
        'tags' => 'array',
    ];

    /**
     * Relation avec la catégorie de dépenses
     */
    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    /**
     * Relation avec l'ancienne table Category (pour compatibilité)
     * @deprecated - Utilisez expenseCategory() à la place
     */
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /**
     * Scope pour filtrer par période
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('expense_date', [$startDate, $endDate]);
    }

    /**
     * Scope pour filtrer par mois
     */
    public function scopeInMonth($query, $month, $year = null)
    {
        $year = $year ?? now()->year;
        return $query->whereMonth('expense_date', $month)
                    ->whereYear('expense_date', $year);
    }

    /**
     * Scope pour filtrer par année
     */
    public function scopeInYear($query, $year)
    {
        return $query->whereYear('expense_date', $year);
    }

    /**
     * Scope pour les dépenses récurrentes
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope pour filtrer par catégorie
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('expense_category_id', $categoryId);
    }

    /**
     * Accessor pour formater le montant
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2) . ' MAD';
    }

    /**
     * Accessor pour obtenir le nom de la catégorie
     */
    public function getCategoryNameAttribute()
    {
        return $this->expenseCategory?->name ?? 'Sans catégorie';
    }

    /**
     * Vérifie si la dépense est récente (moins de 7 jours)
     */
    public function isRecent()
    {
        return $this->expense_date->diffInDays(now()) <= 7;
    }

    /**
     * Obtient les statistiques pour une période donnée
     */
    public static function getStatsForPeriod($startDate, $endDate)
    {
        return [
            'total' => self::inPeriod($startDate, $endDate)->sum('amount'),
            'count' => self::inPeriod($startDate, $endDate)->count(),
            'average' => self::inPeriod($startDate, $endDate)->avg('amount'),
            'by_category' => self::inPeriod($startDate, $endDate)
                ->with('expenseCategory')
                ->get()
                ->groupBy('expense_category_id')
                ->map(function ($expenses) {
                    return [
                        'name' => $expenses->first()->category_name,
                        'total' => $expenses->sum('amount'),
                        'count' => $expenses->count(),
                    ];
                }),
        ];
    }
}