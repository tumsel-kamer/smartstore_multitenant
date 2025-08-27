<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'color',
        'icon',
        'is_active',
        'budget_limit',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'budget_limit' => 'decimal:2',
    ];

    /**
     * Relation avec les dépenses
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'expense_category_id');
    }

    /**
     * Scope pour les catégories actives
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Calcule le total des dépenses pour cette catégorie
     */
    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    /**
     * Calcule le pourcentage du budget utilisé
     */
    public function getBudgetUsagePercentageAttribute()
    {
        if (!$this->budget_limit || $this->budget_limit == 0) {
            return 0;
        }

        $totalExpenses = $this->total_expenses;
        return ($totalExpenses / $this->budget_limit) * 100;
    }

    /**
     * Vérifie si le budget est dépassé
     */
    public function isBudgetExceeded()
    {
        if (!$this->budget_limit) {
            return false;
        }

        return $this->total_expenses > $this->budget_limit;
    }

    /**
     * Obtient la couleur par défaut si aucune n'est définie
     */
    public function getColorAttribute($value)
    {
        return $value ?? '#6c757d';
    }

    /**
     * Obtient l'icône par défaut si aucune n'est définie
     */
    public function getIconAttribute($value)
    {
        return $value ?? 'fa-money-bill';
    }
}