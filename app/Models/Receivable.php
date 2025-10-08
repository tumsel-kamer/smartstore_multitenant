<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use App\Models\ReceivablePayment; // Import the ReceivablePayment model

class Receivable extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference',
        'customer_id',
        'sale_id',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'issue_date',
        'due_date',
        'paid_date',
        'status',
        'description',
        'notes',
        'reminder_count',
        'last_reminder_date',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'last_reminder_date' => 'date',
        'reminder_count' => 'integer',
    ];

    /**
     * Boot method pour générer automatiquement la référence
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($receivable) {
            if (empty($receivable->reference)) {
                $receivable->reference = static::generateReference();
            }
            
            // Calculer le montant restant
            $receivable->remaining_amount = $receivable->total_amount - ($receivable->paid_amount ?? 0);
            
            // Définir le statut initial
            if (empty($receivable->status)) {
                $receivable->status = 'pending';
            }
        });

        static::updating(function ($receivable) {
            // Recalculer le montant restant
            $receivable->remaining_amount = $receivable->total_amount - $receivable->paid_amount;
            
            // Mettre à jour le statut automatiquement
            $receivable->updateStatus();
        });
    }

    /**
     * Générer une référence unique
     */
    public static function generateReference(): string
    {
        $year = date('Y');
        $lastReceivable = static::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastReceivable ? intval(substr($lastReceivable->reference, -4)) + 1 : 1;

        return 'CRE-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mettre à jour le statut automatiquement
     */
    public function updateStatus(): void
    {
        if ($this->status === 'cancelled') {
            return; // Ne pas modifier si annulé
        }

        if ($this->remaining_amount <= 0) {
            $this->status = 'paid';
            $this->paid_date = now();
        } elseif ($this->paid_amount > 0) {
            $this->status = 'partial';
        } elseif ($this->due_date < now() && $this->remaining_amount > 0) {
            $this->status = 'overdue';
        } else {
            $this->status = 'pending';
        }
    }

    /**
     * Vérifier si la créance est en retard
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'paid' 
            && $this->status !== 'cancelled' 
            && $this->due_date < now();
    }

    /**
     * Nombre de jours de retard
     */
    public function getDaysOverdueAttribute(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return now()->diffInDays($this->due_date);
    }

    /**
     * Pourcentage payé
     */
    public function getPaymentPercentageAttribute(): float
    {
        if ($this->total_amount == 0) {
            return 0;
        }

        return round(($this->paid_amount / $this->total_amount) * 100, 2);
    }

    /**
     * Relations
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeDueThisWeek($query)
    {
        return $query->whereBetween('due_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeDueThisMonth($query)
    {
        return $query->whereYear('due_date', now()->year)
                     ->whereMonth('due_date', now()->month);
    }

    /**
     * Ajouter un paiement
     */
    public function addPayment(array $data): ReceivablePayment
    {
        $payment = $this->payments()->create($data);
        
        // Mettre à jour le montant payé
        $this->paid_amount += $payment->amount;
        $this->save();
        
        return $payment;
    }
}