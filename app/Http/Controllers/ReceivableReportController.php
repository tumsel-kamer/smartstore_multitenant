<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\ReceivablePayment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReceivableReportController extends Controller
{
    /**
     * Dashboard des créances
     */
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->endOfMonth()->toDateString();

        // Vue d'ensemble
        $overview = [
            'total_receivables' => Receivable::sum('total_amount'),
            'total_paid' => Receivable::sum('paid_amount'),
            'total_remaining' => Receivable::sum('remaining_amount'),
            'overdue_amount' => Receivable::overdue()->sum('remaining_amount'),
            'overdue_count' => Receivable::overdue()->count(),
        ];

        // Créances par statut
        $byStatus = Receivable::select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(remaining_amount) as total'))
            ->groupBy('status')
            ->get();

        // Top 10 clients avec créances
        $topCustomers = Receivable::select('customer_id', DB::raw('SUM(remaining_amount) as total'))
            ->with('customer')
            ->where('remaining_amount', '>', 0)
            ->groupBy('customer_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Créances par échéance
        $dueThisWeek = Receivable::dueThisWeek()->where('status', '!=', 'paid')->get();
        $dueThisMonth = Receivable::dueThisMonth()->where('status', '!=', 'paid')->get();

        // Évolution des paiements (30 derniers jours)
        $paymentsEvolution = ReceivablePayment::select(
                DB::raw('DATE(payment_date) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('payment_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Créances anciennes (>90 jours)
        $oldReceivables = Receivable::where('status', '!=', 'paid')
            ->where('due_date', '<', now()->subDays(90))
            ->with('customer')
            ->orderBy('due_date')
            ->get();

        return view('receivables.reports.index', compact(
            'overview',
            'byStatus',
            'topCustomers',
            'dueThisWeek',
            'dueThisMonth',
            'paymentsEvolution',
            'oldReceivables',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Rapport détaillé par client
     */
    public function byCustomer(Request $request)
    {
        $query = Customer::withCount(['receivables'])
            ->withSum('receivables', 'total_amount')
            ->withSum('receivables', 'paid_amount')
            ->withSum('receivables', 'remaining_amount')
            ->having('receivables_count', '>', 0);

        if ($request->filled('has_overdue')) {
            $query->whereHas('receivables', function ($q) {
                $q->where('status', 'overdue');
            });
        }

        $customers = $query->orderBy('receivables_sum_remaining_amount', 'desc')
            ->paginate(20);

        return view('receivables.reports.by-customer', compact('customers'));
    }

    /**
     * Rapport d'âge des créances (Aging Report)
     */
    public function aging(Request $request)
    {
        $today = now();

        $agingData = Receivable::where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->with('customer')
            ->get()
            ->map(function ($receivable) use ($today) {
                $daysOverdue = $receivable->due_date->diffInDays($today, false);
                
                // Catégoriser par tranche d'âge
                if ($daysOverdue < 0) {
                    $category = 'current'; // Pas encore échu
                } elseif ($daysOverdue <= 30) {
                    $category = '0-30';
                } elseif ($daysOverdue <= 60) {
                    $category = '31-60';
                } elseif ($daysOverdue <= 90) {
                    $category = '61-90';
                } else {
                    $category = '90+';
                }

                return [
                    'receivable' => $receivable,
                    'days_overdue' => max(0, $daysOverdue),
                    'category' => $category,
                ];
            });

        // Grouper par catégorie
        $summary = [
            'current' => [
                'label' => 'En cours (pas encore échu)',
                'count' => $agingData->where('category', 'current')->count(),
                'amount' => $agingData->where('category', 'current')->sum('receivable.remaining_amount'),
            ],
            '0-30' => [
                'label' => '0-30 jours',
                'count' => $agingData->where('category', '0-30')->count(),
                'amount' => $agingData->where('category', '0-30')->sum('receivable.remaining_amount'),
            ],
            '31-60' => [
                'label' => '31-60 jours',
                'count' => $agingData->where('category', '31-60')->count(),
                'amount' => $agingData->where('category', '31-60')->sum('receivable.remaining_amount'),
            ],
            '61-90' => [
                'label' => '61-90 jours',
                'count' => $agingData->where('category', '61-90')->count(),
                'amount' => $agingData->where('category', '61-90')->sum('receivable.remaining_amount'),
            ],
            '90+' => [
                'label' => 'Plus de 90 jours',
                'count' => $agingData->where('category', '90+')->count(),
                'amount' => $agingData->where('category', '90+')->sum('receivable.remaining_amount'),
            ],
        ];

        return view('receivables.reports.aging', compact('agingData', 'summary'));
    }

    /**
     * Rapport des paiements
     */
    public function payments(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        $query = ReceivablePayment::with(['receivable.customer', 'bankAccount'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('customer_id')) {
            $query->whereHas('receivable', function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(20);

        // Statistiques
        $stats = [
            'total_amount' => $payments->sum('amount'),
            'count' => $payments->total(),
            'by_method' => ReceivablePayment::select('payment_method', DB::raw('SUM(amount) as total'))
                ->whereBetween('payment_date', [$startDate, $endDate])
                ->groupBy('payment_method')
                ->get(),
        ];

        return view('receivables.reports.payments', compact('payments', 'stats', 'startDate', 'endDate'));
    }

    /**
     * Rapport des relances
     */
    public function reminders(Request $request)
    {
        $receivables = Receivable::where('reminder_count', '>', 0)
            ->with('customer')
            ->orderBy('last_reminder_date', 'desc')
            ->paginate(20);

        $stats = [
            'total_reminders' => Receivable::sum('reminder_count'),
            'customers_reminded' => Receivable::where('reminder_count', '>', 0)->distinct('customer_id')->count(),
            'last_week' => Receivable::where('last_reminder_date', '>=', now()->subWeek())->count(),
        ];

        return view('receivables.reports.reminders', compact('receivables', 'stats'));
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'overview'); // overview, aging, payments

        // TODO: Implémenter l'export Excel avec Laravel Excel ou PhpSpreadsheet
        
        return back()->with('info', 'Fonctionnalité d\'export en cours de développement.');
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'overview');

        // TODO: Implémenter l'export PDF avec DomPDF ou similaire
        
        return back()->with('info', 'Fonctionnalité d\'export en cours de développement.');
    }
}