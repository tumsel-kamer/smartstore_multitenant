<?php

namespace App\Services;

use App\Models\Receivable;
use App\Models\Sale;
use App\Models\Customer;
use Carbon\Carbon;

class ReceivableService
{
    /**
     * Créer automatiquement une créance à partir d'une vente
     */
    public function createFromSale(Sale $sale, ?int $daysUntilDue = 30): Receivable
    {
        // Vérifier si la vente a déjà une créance
        if ($sale->hasReceivable()) {
            throw new \Exception('Cette vente a déjà une créance associée.');
        }

        // Vérifier que la vente n'est pas entièrement payée
        if ($sale->payment_status === 'paid') {
            throw new \Exception('Cette vente est déjà payée en intégralité.');
        }

        // Calculer le montant de la créance
        $remainingAmount = $sale->total_amount;
        
        if ($sale->payment_status === 'partial') {
            // Si paiement partiel, calculer le reste à payer
            $paidAmount = $sale->payments()->sum('amount') ?? 0;
            $remainingAmount = $sale->total_amount - $paidAmount;
        }

        // Créer la créance
        $receivable = Receivable::create([
            'customer_id' => $sale->customer_id,
            'sale_id' => $sale->id,
            'total_amount' => $remainingAmount,
            'paid_amount' => 0,
            'remaining_amount' => $remainingAmount,
            'issue_date' => now(),
            'due_date' => now()->addDays($daysUntilDue),
            'status' => 'pending',
            'description' => "Créance pour la vente {$sale->reference}",
            'created_by' => auth()->id(),
        ]);

        // Mettre à jour le statut de paiement de la vente
        $sale->update(['payment_status' => 'pending_receivable']);

        return $receivable;
    }

    /**
     * Créer une créance manuelle
     */
    public function createManual(array $data): Receivable
    {
        $data['created_by'] = auth()->id();
        $data['paid_amount'] = 0;
        $data['remaining_amount'] = $data['total_amount'];
        $data['status'] = 'pending';

        return Receivable::create($data);
    }

    /**
     * Calculer les statistiques de créances d'un client
     */
    public function getCustomerReceivablesStats(Customer $customer): array
    {
        $receivables = $customer->receivables;

        return [
            'total_receivables' => $receivables->count(),
            'total_amount' => $receivables->sum('total_amount'),
            'paid_amount' => $receivables->sum('paid_amount'),
            'remaining_amount' => $receivables->sum('remaining_amount'),
            'overdue_count' => $receivables->where('status', 'overdue')->count(),
            'overdue_amount' => $receivables->where('status', 'overdue')->sum('remaining_amount'),
            'pending_count' => $receivables->where('status', 'pending')->count(),
            'partial_count' => $receivables->where('status', 'partial')->count(),
            'oldest_receivable' => $receivables->where('status', '!=', 'paid')
                ->where('status', '!=', 'cancelled')
                ->sortBy('issue_date')
                ->first(),
        ];
    }

    /**
     * Vérifier les créances en retard et mettre à jour leur statut
     */
    public function checkOverdueReceivables(): int
    {
        $updated = 0;

        $receivables = Receivable::where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'overdue')
            ->where('due_date', '<', now())
            ->get();

        foreach ($receivables as $receivable) {
            $receivable->update(['status' => 'overdue']);
            $updated++;
        }

        return $updated;
    }

    /**
     * Envoyer des rappels automatiques pour les créances à échoir
     */
    public function sendAutomaticReminders(int $daysBeforeDue = 3): array
    {
        $receivables = Receivable::where('status', 'pending')
            ->whereBetween('due_date', [now(), now()->addDays($daysBeforeDue)])
            ->with('customer')
            ->get();

        $sent = 0;
        $failed = 0;

        foreach ($receivables as $receivable) {
            try {
                $receivable->sendReminder('email');
                $sent++;
            } catch (\Exception $e) {
                $failed++;
                \Log::error("Erreur envoi rappel créance {$receivable->reference}: {$e->getMessage()}");
            }
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'total' => $receivables->count(),
        ];
    }

    /**
     * Consolider plusieurs ventes en une seule créance
     */
    public function consolidateSales(Customer $customer, array $saleIds, ?int $daysUntilDue = 30): Receivable
    {
        $sales = Sale::whereIn('id', $saleIds)
            ->where('customer_id', $customer->id)
            ->where('payment_status', '!=', 'paid')
            ->get();

        if ($sales->isEmpty()) {
            throw new \Exception('Aucune vente valide trouvée pour consolidation.');
        }

        $totalAmount = $sales->sum('total_amount');
        $description = "Consolidation de " . $sales->count() . " vente(s): " . 
                      $sales->pluck('reference')->implode(', ');

        $receivable = Receivable::create([
            'customer_id' => $customer->id,
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'remaining_amount' => $totalAmount,
            'issue_date' => now(),
            'due_date' => now()->addDays($daysUntilDue),
            'status' => 'pending',
            'description' => $description,
            'created_by' => auth()->id(),
        ]);

        // Associer les ventes à la créance (nécessite une colonne receivable_id dans sales)
        // $sales->each->update(['receivable_id' => $receivable->id]);

        return $receivable;
    }

    /**
     * Générer un plan de paiement échelonné
     */
    public function generatePaymentPlan(Receivable $receivable, int $installments): array
    {
        if ($installments < 2) {
            throw new \Exception('Le nombre d\'échéances doit être au moins 2.');
        }

        $amountPerInstallment = round($receivable->remaining_amount / $installments, 2);
        $lastInstallment = $receivable->remaining_amount - ($amountPerInstallment * ($installments - 1));

        $plan = [];
        $currentDate = Carbon::parse($receivable->due_date);

        for ($i = 1; $i <= $installments; $i++) {
            $plan[] = [
                'installment_number' => $i,
                'amount' => $i === $installments ? $lastInstallment : $amountPerInstallment,
                'due_date' => $currentDate->copy()->addMonths($i - 1),
                'status' => 'pending',
            ];
        }

        return $plan;
    }

    /**
     * Calculer le taux de recouvrement
     */
    public function getRecoveryRate(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = Receivable::query();

        if ($startDate && $endDate) {
            $query->whereBetween('issue_date', [$startDate, $endDate]);
        }

        $totalAmount = $query->sum('total_amount');
        $paidAmount = $query->sum('paid_amount');
        
        $recoveryRate = $totalAmount > 0 ? ($paidAmount / $totalAmount) * 100 : 0;

        return [
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $totalAmount - $paidAmount,
            'recovery_rate' => round($recoveryRate, 2),
            'period' => [
                'start' => $startDate?->toDateString(),
                'end' => $endDate?->toDateString(),
            ],
        ];
    }
}