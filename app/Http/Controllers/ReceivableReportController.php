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
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $data = [];

        for ($m = 1; $m <= 12; $m++) {
            $startDate = Carbon::create($year, $m, 1)->startOfMonth();
            $endDate = Carbon::create($year, $m, 1)->endOfMonth();

            $data[$m] = [
                'month' => $startDate->format('F Y'),
                'total' => Receivable::whereBetween('issue_date', [$startDate, $endDate])->sum('total_amount'),
                'paid' => Receivable::whereBetween('issue_date', [$startDate, $endDate])->sum('paid_amount'),
                'remaining' => Receivable::whereBetween('issue_date', [$startDate, $endDate])->sum('remaining_amount'),
                'count' => Receivable::whereBetween('issue_date', [$startDate, $endDate])->count(),
            ];
        }

        $years = Receivable::selectRaw('YEAR(issue_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('receivables.reports.monthly', compact('data', 'year', 'month', 'years'));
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

        $buckets = [
            'current' => [
                'label' => 'À jour',
                'receivables' => Receivable::where('status', '!=', 'paid')
                    ->where('due_date', '>=', $today)
                    ->with('customer')
                    ->get(),
            ],
            '1_30' => [
                'label' => '1-30 jours',
                'receivables' => Receivable::where('status', '!=', 'paid')
                    ->whereBetween('due_date', [$today->copy()->subDays(30), $today->copy()->subDays(1)])
                    ->with('customer')
                    ->get(),
            ],
            '31_60' => [
                'label' => '31-60 jours',
                'receivables' => Receivable::where('status', '!=', 'paid')
                    ->whereBetween('due_date', [$today->copy()->subDays(60), $today->copy()->subDays(31)])
                    ->with('customer')
                    ->get(),
            ],
            '61_90' => [
                'label' => '61-90 jours',
                'receivables' => Receivable::where('status', '!=', 'paid')
                    ->whereBetween('due_date', [$today->copy()->subDays(90), $today->copy()->subDays(61)])
                    ->with('customer')
                    ->get(),
            ],
            '90_plus' => [
                'label' => '+90 jours',
                'receivables' => Receivable::where('status', '!=', 'paid')
                    ->where('due_date', '<', $today->copy()->subDays(90))
                    ->with('customer')
                    ->get(),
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