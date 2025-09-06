<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;

class SecurityAuditController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:voir-logs-systeme');
    }

    /**
     * Dashboard principal de sécurité
     */
    public function index(Request $request): View
    {
        // Statistiques générales
        $stats = [
            'total_connections_today' => $this->getConnectionsToday(),
            'failed_attempts_today' => $this->getFailedAttemptsToday(),
            'active_sessions' => $this->getActiveSessions(),
            'critical_actions_today' => $this->getCriticalActionsToday(),
            'suspicious_activities' => $this->getSuspiciousActivities(),
        ];

        // Graphiques des derniers 7 jours
        $chartData = $this->getWeeklySecurityChart();

        // Dernières activités critiques
        $recentCriticalActions = AuditLog::whereIn('action', ['deleted', 'updated', 'created'])
            ->whereIn('resource_type', ['User', 'Role', 'Permission'])
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        // Top utilisateurs actifs
        $topActiveUsers = $this->getTopActiveUsers();

        return view('admin.security.index', compact(
            'stats', 
            'chartData', 
            'recentCriticalActions', 
            'topActiveUsers'
        ));
    }

    /**
     * Journaux d'audit détaillés
     */
    public function auditLogs(Request $request): View
    {
        $query = AuditLog::with('user')->latest();

        // Filtres
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('resource_type')) {
            $query->where('resource_type', $request->resource_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', $request->ip_address);
        }

        if ($request->has('failed_only')) {
            $query->where('success', false);
        }

        $logs = $query->paginate(50);

        // Données pour les filtres
        $users = User::select('id', 'name')->get();
        $actions = AuditLog::select('action')->distinct()->pluck('action')->sort();
        $resourceTypes = AuditLog::select('resource_type')->distinct()->pluck('resource_type')->sort();

        return view('admin.security.audit-logs', compact(
            'logs', 
            'users', 
            'actions', 
            'resourceTypes'
        ));
    }

    /**
     * Analyse des connexions suspectes
     */
    public function suspiciousActivities(Request $request): View
    {
        $activities = collect();

        // Connexions multiples depuis différentes IP
        $multipleIPConnections = $this->getMultipleIPConnections();
        
        // Tentatives de connexion échouées répétées
        $repeatedFailedAttempts = $this->getRepeatedFailedAttempts();
        
        // Accès à des heures inhabituelles
        $unusualTimeAccess = $this->getUnusualTimeAccess();
        
        // Actions critiques en masse
        $massActions = $this->getMassActions();

        $activities = $activities->merge($multipleIPConnections)
                                ->merge($repeatedFailedAttempts)
                                ->merge($unusualTimeAccess)
                                ->merge($massActions)
                                ->sortByDesc('risk_score');

        return view('admin.security.suspicious', compact('activities'));
    }

    /**
     * Rapport de sécurité détaillé
     */
    public function securityReport(Request $request)
    {
        $period = $request->get('period', '30'); // Derniers 30 jours par défaut
        $startDate = Carbon::now()->subDays($period);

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
            ->where('created_at', '>=', $startDate)
            ->latest()
            ->paginate(100);

        $stats = [
            'total_actions' => AuditLog::where('user_id', $user->id)
                ->where('created_at', '>=', $startDate)
                ->count(),
            'failed_attempts' => AuditLog::where('user_id', $user->id)
                ->where('created_at', '>=', $startDate)
                ->where('success', false)
                ->count(),
            'unique_ips' => AuditLog::where('user_id', $user->id)
                ->where('created_at', '>=', $startDate)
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

    // === MÉTHODES PRIVÉES ===

    private function getConnectionsToday(): int
    {
        return AuditLog::whereDate('created_at', today())
            ->where('action', 'login')
            ->where('success', true)
            ->count();
    }

    private function getFailedAttemptsToday(): int
    {
        return AuditLog::whereDate('created_at', today())
            ->where('success', false)
            ->count();
    }

    private function getActiveSessions(): int
    {
        // Compter les sessions actives (dernière activité < 30 min)
        return AuditLog::where('created_at', '>=', Carbon::now()->subMinutes(30))
            ->distinct('session_id')
            ->count();
    }

    private function getCriticalActionsToday(): int
    {
        return AuditLog::whereDate('created_at', today())
            ->whereIn('action', ['deleted', 'created', 'updated'])
            ->whereIn('resource_type', ['User', 'Role', 'Permission'])
            ->count();
    }

    private function getSuspiciousActivities(): int
    {
        $suspicious = 0;
        
        // Connexions échouées répétées
        $suspicious += AuditLog::whereDate('created_at', today())
            ->where('success', false)
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= 5')
            ->count();

        // Connexions depuis plusieurs IP pour un même utilisateur
        $suspicious += AuditLog::whereDate('created_at', today())
            ->where('action', 'login')
            ->groupBy('user_id')
            ->havingRaw('COUNT(DISTINCT ip_address) >= 3')
            ->count();

        return $suspicious;
    }

    private function getWeeklySecurityChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'successful_logins' => AuditLog::whereDate('created_at', $date)
                    ->where('action', 'login')
                    ->where('success', true)
                    ->count(),
                'failed_attempts' => AuditLog::whereDate('created_at', $date)
                    ->where('success', false)
                    ->count(),
                'critical_actions' => AuditLog::whereDate('created_at', $date)
                    ->whereIn('action', ['deleted', 'created', 'updated'])
                    ->count(),
            ];
        }
        return $data;
    }

    private function getTopActiveUsers(): array
    {
        return AuditLog::select('user_id', 'user_name', DB::raw('COUNT(*) as actions_count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name')
            ->orderByDesc('actions_count')
            ->take(10)
            ->get()
            ->toArray();
    }

    private function getMultipleIPConnections(): array
    {
        $results = AuditLog::select('user_id', 'user_name', DB::raw('COUNT(DISTINCT ip_address) as ip_count'))
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->where('action', 'login')
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name')
            ->havingRaw('COUNT(DISTINCT ip_address) >= 3')
            ->get();

        return $results->map(function ($item) {
            return [
                'type' => 'Connexions multiples IP',
                'user_id' => $item->user_id,
                'user_name' => $item->user_name,
                'details' => "Connexions depuis {$item->ip_count} IP différentes",
                'risk_score' => min($item->ip_count * 20, 100),
                'detected_at' => Carbon::now(),
            ];
        })->toArray();
    }

    private function getRepeatedFailedAttempts(): array
    {
        $results = AuditLog::select('ip_address', DB::raw('COUNT(*) as attempts'))
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->where('success', false)
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= 5')
            ->get();

        return $results->map(function ($item) {
            return [
                'type' => 'Tentatives échouées répétées',
                'ip_address' => $item->ip_address,
                'details' => "{$item->attempts} tentatives échouées",
                'risk_score' => min($item->attempts * 10, 100),
                'detected_at' => Carbon::now(),
            ];
        })->toArray();
    }

    private function getUnusualTimeAccess(): array
    {
        // Accès entre 23h et 5h
        $results = AuditLog::whereTime('created_at', '>=', '23:00:00')
            ->orWhereTime('created_at', '<=', '05:00:00')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with('user')
            ->get()
            ->groupBy('user_id');

        $activities = [];
        foreach ($results as $userId => $logs) {
            if ($logs->count() >= 3) { // Au moins 3 accès nocturnes
                $activities[] = [
                    'type' => 'Accès à heures inhabituelles',
                    'user_id' => $userId,
                    'user_name' => $logs->first()->user?->name,
                    'details' => "Activité nocturne ({$logs->count()} actions)",
                    'risk_score' => 40,
                    'detected_at' => Carbon::now(),
                ];
            }
        }

        return $activities;
    }

    private function getMassActions(): array
    {
        // Actions en masse (>20 actions en moins d'1h)
        $results = AuditLog::select('user_id', 'user_name', 'action', DB::raw('COUNT(*) as action_count'))
            ->where('created_at', '>=', Carbon::now()->subHour())
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name', 'action')
            ->havingRaw('COUNT(*) >= 20')
            ->get();

        return $results->map(function ($item) {
            return [
                'type' => 'Actions en masse',
                'user_id' => $item->user_id,
                'user_name' => $item->user_name,
                'details' => "{$item->action_count} actions '{$item->action}' en 1h",
                'risk_score' => min($item->action_count * 2, 90),
                'detected_at' => Carbon::now(),
            ];
        })->toArray();
    }

    private function analyzeUserPatterns($user, $startDate): array
    {
        $logs = AuditLog::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate)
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