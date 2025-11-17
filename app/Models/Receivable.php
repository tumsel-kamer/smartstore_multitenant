<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use App\Models\Scopes\StoreScope;
use App\Models\ReceivableReminder;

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
     * Statuts disponibles
     */
    public const STATUSES = [
        'pending' => 'En attente',
        'partial' => 'Partiellement payée',
        'paid' => 'Payée',
        'overdue' => 'En retard',
        'cancelled' => 'Annulée',
    ];

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();
        
        static::addGlobalScope(new StoreScope);

        static::creating(function ($receivable) {
            if (empty($receivable->reference)) {
                $receivable->reference = static::generateReference();
            }
            
            $receivable->remaining_amount = $receivable->total_amount - ($receivable->paid_amount ?? 0);
            
            if (empty($receivable->status)) {
                $receivable->status = 'pending';
            }
        });

        static::updating(function ($receivable) {
            $receivable->remaining_amount = $receivable->total_amount - $receivable->paid_amount;
            $receivable->updateStatus();
        });
    }

    /**
     * Génération de référence unique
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
     * Mise à jour automatique du statut
     */
    /**
     * Mise à jour automatique du statut
     */
    public function updateStatus(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }

        // Vérifier d'abord si c'est payé
        if ($this->remaining_amount <= 0) {
            $this->status = 'paid';
            $this->paid_date = now();
            return;
        }

        // Vérifier ensuite si c'est en retard (priorité sur partial)
        if ($this->due_date < now()) {
            $this->status = 'overdue';
            return;
        }

        // Puis vérifier si c'est partiellement payé
        if ($this->paid_amount > 0) {
            $this->status = 'partial';
            return;
        }

        // Sinon, c'est en attente
        $this->status = 'pending';
    }

    /**
     * Vérifications
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'paid' 
            && $this->status !== 'cancelled' 
            && $this->due_date < now();
    }

    public function canBeCancelled(): bool
    {
        return $this->paid_amount == 0 && $this->status !== 'paid';
    }

    public function canReceivePayment(): bool
    {
        return $this->status !== 'paid' && $this->status !== 'cancelled';
    }

    /**
     * Attributs calculés
     */
    public function getDaysOverdueAttribute(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return now()->diffInDays($this->due_date);
    }

    public function getPaymentPercentageAttribute(): float
    {
        if ($this->total_amount == 0) {
            return 0;
        }
        return round(($this->paid_amount / $this->total_amount) * 100, 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'paid' => 'success',
            'partial' => 'info',
            'pending' => 'warning',
            'overdue' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    public function getDaysUntilDueAttribute(): int
    {
        return now()->diffInDays($this->due_date, false);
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

    public function reminders(): HasMany
    {
        return $this->hasMany(ReceivableReminder::class);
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

    public function scopeDueSoon($query, int $days = 7)
    {
        return $query->whereBetween('due_date', [
            now(),
            now()->addDays($days)
        ])->where('status', '!=', 'paid');
    }

    /**
     * Ajouter un paiement
     */
    public function addPayment(array $data): ReceivablePayment
    {
        if (!$this->canReceivePayment()) {
            throw new \Exception('Cette créance ne peut plus recevoir de paiement.');
        }

        if ($data['amount'] > $this->remaining_amount) {
            throw new \Exception('Le montant du paiement dépasse le montant restant dû.');
        }

        $payment = $this->payments()->create($data);
        
        $this->paid_amount += $payment->amount;
        $this->save();
        
        return $payment;
    }

    /**
     * Envoyer un rappel
     */
    public function sendReminder(string $type, ?string $message = null): ReceivableReminder
    {
        return $this->reminders()->create([
            'type' => $type,
            'sent_date' => now(),
            'message' => $message ?? $this->getDefaultReminderMessage(),
            'status' => 'sent',
            'sent_by' => auth()->id(),
        ]);
    }

    /**
     * Message de rappel par défaut
     */
    protected function getDefaultReminderMessage(): string
    {
        return "Rappel : Votre créance {$this->reference} d'un montant de {$this->remaining_amount} FCFA est " .
               ($this->isOverdue() ? "en retard de {$this->days_overdue} jours." : "à échéance le {$this->due_date->format('d/m/Y')}.");
    }
}