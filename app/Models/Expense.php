<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    // CORRECTION: Ajout du champ proof_document
    protected $fillable = [
        'user_id', 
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
        'proof_document', // NOUVEAU: Champ pour le document de preuve
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'is_recurring' => 'boolean',
        'tags' => 'array',
    ];

    /**
     * Scope to filter by current authenticated user
     */
    public function scopeForCurrentUser($query)
    {
        return $query->where('user_id', auth()->id());
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically add user_id when creating
        static::creating(function ($expense) {
            if (Auth::check()) {
                $expense->user_id = Auth::id();
            }
        });
    }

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
     * NOUVEAU: Accessor pour obtenir l'URL du document de preuve
     */
    public function getProofDocumentUrlAttribute()
    {
        if (!$this->proof_document) {
            return null;
        }
        
        return asset('storage/' . $this->proof_document);
    }

    /**
     * NOUVEAU: Vérifier si un document de preuve existe
     */
    public function hasProofDocument()
    {
        return !empty($this->proof_document);
    }

    /**
     * NOUVEAU: Obtenir le nom du fichier de preuve
     */
    public function getProofDocumentNameAttribute()
    {
        if (!$this->proof_document) {
            return null;
        }
        
        return basename($this->proof_document);
    }

    /**
     * NOUVEAU: Obtenir l'extension du fichier de preuve
     */
    public function getProofDocumentExtensionAttribute()
    {
        if (!$this->proof_document) {
            return null;
        }
        
        return strtolower(pathinfo($this->proof_document, PATHINFO_EXTENSION));
    }

    /**
     * NOUVEAU: Vérifier si le document de preuve est une image
     */
    public function isProofDocumentImage()
    {
        $imageExtensions = ['jpg', 'jpeg', 'png'];
        return in_array($this->proof_document_extension, $imageExtensions);
    }

    /**
     * NOUVEAU: Vérifier si le document de preuve est un PDF
     */
    public function isProofDocumentPdf()
    {
        return $this->proof_document_extension === 'pdf';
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
    public static function getStatsForPeriod($startDate, $endDate, $userId = null)
    {
        $query = self::inPeriod($startDate, $endDate);
        
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        return [
            'total' => $query->sum('amount'),
            'count' => $query->count(),
            'average' => $query->avg('amount'),
            'by_category' => $query->with('expenseCategory')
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