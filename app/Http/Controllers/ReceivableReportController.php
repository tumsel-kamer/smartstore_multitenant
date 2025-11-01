<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReceivableReportController extends Controller
{
    /**
     * Index des rapports
     */
    public function index()
    {
        return view('receivables.reports.index');
    }

    /**
     * Rapport par client
     * @param Request $request
    */
    public function byCustomer()
    {
        $customers = Customer::with('receivables')
            ->whereHas('receivables')
            ->get();

        $stats = [
            'total_customers' => $customers->count(),
            'total_amount' => Receivable::sum('total_amount'),
            'paid_amount' => Receivable::sum('paid_amount'),
            'remaining_amount' => Receivable::sum('remaining_amount'),
        ];

        return view('receivables.reports.by-customer', compact('customers', 'stats'));
    }

    /**
     * Rapport mensuel
     */
    public function monthly(Request $request)
    {
        $year = (int) $request->input('year', now()->year);

        // Fetch all data for the year in one query
        $monthlyData = Receivable::whereYear('issue_date', $year)
            ->selectRaw('MONTH(issue_date) as month, 
                         SUM(total_amount) as total, 
                         SUM(paid_amount) as paid, 
                         SUM(remaining_amount) as remaining, 
                         COUNT(*) as count')
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthData = $monthlyData->get($m);
            $data[$m] = [
                'month' => Carbon::create($year, $m, 1)->format('F Y'),
                'total' => $monthData->total ?? 0,
                'paid' => $monthData->paid ?? 0,
                'remaining' => $monthData->remaining ?? 0,
                'count' => $monthData->count ?? 0,
            ];
        }

        $years = Receivable::selectRaw('YEAR(issue_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('receivables.reports.monthly', compact('data', 'year', 'years'));
    }

    /**
     * Rapport par échéance
     */
    public function byDueDate(Request $request)
    {
        $data = [
            'due_today' => Receivable::whereDate('due_date', today())
                ->where('status', '!=', 'paid')
                ->sum('remaining_amount'),
            'due_this_week' => Receivable::dueThisWeek()
                ->where('status', '!=', 'paid')
                ->sum('remaining_amount'),
            'due_this_month' => Receivable::dueThisMonth()
                ->where('status', '!=', 'paid')
                ->sum('remaining_amount'),
            'overdue' => Receivable::overdue()->sum('remaining_amount'),
            'paid' => Receivable::paid()->sum('total_amount'),
        ];

        $receivables = Receivable::with(['customer'])
            ->where('status', '!=', 'paid')
            ->orderBy('due_date')
            ->get();

        return view('receivables.reports.by-due-date', compact('data', 'receivables'));
    }

    /**
     * Rapport par statut
     */
    public function byStatus(Request $request)
    {
        $statuses = Receivable::STATUSES;

        $data = [];
        foreach ($statuses as $status => $label) {
            $receivables = Receivable::where('status', $status)->get();
            $data[$status] = [
                'label' => $label,
                'count' => $receivables->count(),
                'total' => $receivables->sum('total_amount'),
                'paid' => $receivables->sum('paid_amount'),
                'remaining' => $receivables->sum('remaining_amount'),
                'percentage' => Receivable::count() > 0
                    ? round(($receivables->count() / Receivable::count()) * 100, 2)
                    : 0,
            ];
        }

        $chartData = [
            'labels' => array_values($statuses),
            'counts' => array_map(fn($s) => $data[$s]['count'], array_keys($statuses)),
            'amounts' => array_map(fn($s) => $data[$s]['total'], array_keys($statuses)),
        ];

        return view('receivables.reports.by-status', compact('data', 'chartData'));
    }

    /**
     * Rapport d'âge des créances (Aging Report)
     */
    public function aging(Request $request)
    {
        $today = now();

        // Fetch all unpaid receivables at once
        $unpaidReceivables = Receivable::where('status', '!=', 'paid')
            ->with('customer')
            ->orderBy('due_date')
            ->get();

        $buckets = [
            'current' => [
                'label' => 'À jour',
                'receivables' => $unpaidReceivables->where('due_date', '>=', $today),
            ],
            '1_30' => [
                'label' => '1-30 jours',
                'receivables' => $unpaidReceivables->whereBetween('due_date', [$today->copy()->subDays(30), $today->copy()->subDays(1)]),
            ],
            '31_60' => [
                'label' => '31-60 jours',
                'receivables' => $unpaidReceivables->whereBetween('due_date', [$today->copy()->subDays(60), $today->copy()->subDays(31)]),
            ],
            '61_90' => [
                'label' => '61-90 jours',
                'receivables' => $unpaidReceivables->whereBetween('due_date', [$today->copy()->subDays(90), $today->copy()->subDays(61)]),
            ],
            '90_plus' => [
                'label' => '+90 jours',
                'receivables' => $unpaidReceivables->where('due_date', '<', $today->copy()->subDays(90)),
            ],
        ];

        // Calculer les totaux pour chaque bucket
        foreach ($buckets as &$bucket) {
            $bucket['total'] = $bucket['receivables']->sum('remaining_amount');
            $bucket['count'] = $bucket['receivables']->count();
        }

        return view('receivables.reports.aging', compact('buckets'));
    }

    /**
     * Rapport de paiements
     */
    public function payments(Request $request)
    {
        $year = $request->input('year', now()->year);

        $payments = \App\Models\ReceivablePayment::with(['receivable.customer'])
            ->whereYear('payment_date', $year)
            ->orderBy('payment_date', 'desc')
            ->paginate(50);

        // Statistiques par méthode de paiement
        $byMethod = \App\Models\ReceivablePayment::whereYear('payment_date', $year)
            ->get()
            ->groupBy('payment_method')
            ->map(function ($items) {
                return [
                    'count' => $items->count(),
                    'total' => $items->sum('amount'),
                ];
            });

        $stats = [
            'total_payments' => $payments->total(),
            'total_amount' => \App\Models\ReceivablePayment::whereYear('payment_date', $year)->sum('amount'),
            'average' => \App\Models\ReceivablePayment::whereYear('payment_date', $year)->avg('amount'),
        ];

        $years = \App\Models\ReceivablePayment::selectRaw('YEAR(payment_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('receivables.reports.payments', compact('payments', 'byMethod', 'stats', 'year', 'years'));
    }
}