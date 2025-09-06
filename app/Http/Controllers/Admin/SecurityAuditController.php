<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\SecurityAuditService; // Corrected: Added missing use statement
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class SecurityAuditController extends Controller
{
    public function __construct(private SecurityAuditService $auditService)
    {
        $this->middleware('can:voir-logs-systeme');
    }

    /**
     * Dashboard principal de sécurité
     */
    public function index(Request $request): View
    {
        $data = $this->auditService->getDashboardData();
        return view('admin.security.index', $data);
    }

    /**
     * Journaux d'audit détaillés
     */
    public function auditLogs(Request $request): View
    {
        $data = $this->auditService->getFilteredAuditLogs($request->all());
        return view('admin.security.audit-logs', $data);
    }

    /**
     * Analyse des connexions suspectes
     */
    public function suspiciousActivities(Request $request): View
    {
        $activities = $this->auditService->getSuspiciousActivityReport();
        return view('admin.security.suspicious', compact('activities'));
    }

    /**
     * Rapport de sécurité détaillé
     */
    public function securityReport(Request $request)
    {
        $period = $request->get('period', '30'); // Derniers 30 jours par défaut
        $startDate = now()->subDays($period);

        $report = [
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => Carbon::now(),
            'total_users' => User::count(),
            'active_users' => $this->getActiveUsersCount($startDate),
            'total_sessions' => $this->getTotalSessions($startDate),
            'failed_attempts' => $this->getFailedAttempts($startDate),
            'critical_actions' => $this->getCriticalActions($startDate),
            'security_incidents' => $this->getSecurityIncidents($startDate),
            'top_accessed_resources' => $this->getTopAccessedResources($startDate),
            'geographical_access' => $this->getGeographicalAccess($startDate),
            'device_types' => $this->getDeviceTypes($startDate),
        ];

        if ($request->get('format') === 'pdf') {
            return $this->generateSecurityReportPDF($report);
        }

        return view('admin.security.report', compact('report'));
    }

    /**
     * Détails d'un utilisateur spécifique
     */
    public function userActivity(User $user, Request $request): View
    {
        $period = $request->get('period', 7);
        $startDate = Carbon::now()->subDays($period);

        $activities = AuditLog::where('user_id', $user->id)
            ->where('timestamp', '>=', $startDate)
            ->latest('timestamp')
            ->paginate(100);

        $stats = [
            'total_actions' => AuditLog::where('user_id', $user->id)
                ->where('timestamp', '>=', $startDate)
                ->count(),
            'failed_attempts' => AuditLog::where('user_id', $user->id)
                ->where('timestamp', '>=', $startDate)
                ->where('success', false)
                ->count(),
            'unique_ips' => AuditLog::where('user_id', $user->id)
                ->where('timestamp', '>=', $startDate)
                ->distinct('ip_address')
                ->count(),
            'last_activity' => AuditLog::where('user_id', $user->id)
                ->latest()
                ->value('created_at'),
        ];

        // Analyse des patterns d'activité
        $patterns = $this->analyzeUserPatterns($user, $startDate);

        return view('admin.security.user-activity', compact(
            'user', 
            'activities', 
            'stats', 
            'patterns',
            'period'
        ));
    }

    private function analyzeUserPatterns($user, $startDate): array
    {
        $logs = AuditLog::where('user_id', $user->id)
            ->where('timestamp', '>=', $startDate)
            ->get();

        return [
            'most_active_hour' => $logs->groupBy(function ($log) {
                return $log->created_at->hour;
            })->sortByDesc('count')->keys()->first(),
            
            'most_used_ips' => $logs->groupBy('ip_address')
                ->sortByDesc('count')
                ->take(3)
                ->keys()
                ->toArray(),
                
            'favorite_actions' => $logs->groupBy('action')
                ->sortByDesc('count')
                ->take(5)
                ->map->count()
                ->toArray(),
        ];
    }

    private function generateSecurityReportPDF($report)
    {
        // Génération du PDF avec une librairie comme DomPDF
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.security.report-pdf', compact('report'));
        
        return $pdf->download('security-report-' . date('Y-m-d') . '.pdf');
    }
}