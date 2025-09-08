<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SecurityAuditService
{
    /**
     * Get all data required for the main security dashboard.
     */
    public function getDashboardData(): array
    {
        $stats = $this->getDashboardStats();

        return [
            'stats' => [
                'total_connections_today' => $stats->total_connections_today ?? 0,
                'failed_attempts_today' => $stats->failed_attempts_today ?? 0,
                'active_sessions' => $stats->active_sessions ?? 0,
                'critical_actions_today' => $stats->critical_actions_today ?? 0,
                'suspicious_activities' => $this->countSuspiciousActivities(),
            ],
            'chartData' => $this->getWeeklySecurityChart(),
            'recentCriticalActions' => $this->getRecentCriticalActions(10),
            'topActiveUsers' => $this->getTopActiveUsers(7, 10),
        ];
    }

    /**
     * Get filtered audit logs for the detailed view.
     */
    public function getFilteredAuditLogs(array $filters): array
    {
        $query = AuditLog::with('user')->latest('timestamp');

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }
        if (!empty($filters['resource_type'])) {
            $query->where('resource_type', $filters['resource_type']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('timestamp', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('timestamp', '<=', $filters['date_to']);
        }
        if (!empty($filters['ip_address'])) {
            $query->where('ip_address', $filters['ip_address']);
        }
        if (isset($filters['failed_only'])) {
            $query->where('success', false);
        }

        $logs = $query->paginate(50)->withQueryString();

        // Data for filter dropdowns
        $users = User::select('id', 'name')->orderBy('name')->get();
        $actions = AuditLog::select('action')->distinct()->whereNotNull('action')->pluck('action')->sort();
        $resourceTypes = AuditLog::select('resource_type')->distinct()->whereNotNull('resource_type')->pluck('resource_type')->sort();

        return compact('logs', 'users', 'actions', 'resourceTypes');
    }

    /**
     * Get a collection of all identified suspicious activities.
     */
    public function getSuspiciousActivityReport(): \Illuminate\Support\Collection
    {
        $activities = collect()
            ->merge($this->getMultipleIPConnections())
            ->merge($this->getRepeatedFailedAttempts())
            ->merge($this->getUnusualTimeAccess())
            ->merge($this->getMassActions());

        return $activities->sortByDesc('risk_score');
    }

    /**
     * Optimized query to get multiple dashboard stats at once.
     */
    private function getDashboardStats(): ?object
    {
        $today = today()->toDateString();
        $thirtyMinutesAgo = now()->subMinutes(30);

        return DB::table('audit_logs')
            ->selectRaw("COUNT(CASE WHEN action = 'login' AND success = 1 AND DATE(timestamp) = ? THEN 1 END) as total_connections_today", [$today])
            ->selectRaw("COUNT(CASE WHEN success = 0 AND DATE(timestamp) = ? THEN 1 END) as failed_attempts_today", [$today])
            ->selectRaw("COUNT(DISTINCT CASE WHEN timestamp >= ? THEN session_id END) as active_sessions", [$thirtyMinutesAgo])
            ->selectRaw("COUNT(CASE WHEN action IN ('deleted', 'created', 'updated') AND resource_type IN ('User', 'Role', 'Permission') AND DATE(timestamp) = ? THEN 1 END) as critical_actions_today", [$today])
            ->first();
    }

    private function countSuspiciousActivities(): int
    {
        $suspicious = 0;
        $today = today()->toDateString();

        $suspicious += DB::table('audit_logs')
            ->select('ip_address')
            ->whereDate('timestamp', $today)
            ->where('success', false)
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= ?', [config('security.suspicious_attempts.failed_logins_threshold', 5)])
            ->get()->count();

        $suspicious += DB::table('audit_logs')
            ->select('user_id')
            ->whereDate('timestamp', $today)
            ->where('action', 'login')
            ->groupBy('user_id')
            ->havingRaw('COUNT(DISTINCT ip_address) >= ?', [config('security.suspicious_attempts.multi_ip_threshold', 3)])
            ->get()->count();

        return $suspicious;
    }

    private function getWeeklySecurityChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $day = $date->toDateString();

            $dailyStats = DB::table('audit_logs')
                ->whereDate('timestamp', $day)
                ->selectRaw("COUNT(CASE WHEN action = 'login' AND success = 1 THEN 1 END) as successful_logins")
                ->selectRaw("COUNT(CASE WHEN success = 0 THEN 1 END) as failed_attempts")
                ->selectRaw("COUNT(CASE WHEN action IN ('deleted', 'created', 'updated') THEN 1 END) as critical_actions")
                ->first();

            $data[] = [
                'date' => $date->format('Y-m-d'),
                'successful_logins' => $dailyStats->successful_logins,
                'failed_attempts' => $dailyStats->failed_attempts,
                'critical_actions' => $dailyStats->critical_actions,
            ];
        }
        return $data;
    }

    private function getRecentCriticalActions(int $limit)
    {
        return AuditLog::whereIn('action', ['deleted', 'updated', 'created'])
            ->whereIn('resource_type', ['User', 'Role', 'Permission'])
            ->with('user:id,name')
            ->latest('timestamp')
            ->take($limit)
            ->get();
    }

    private function getTopActiveUsers(int $days, int $limit): array
    {
        return AuditLog::select('user_id', 'user_name', DB::raw('COUNT(*) as actions_count'))
            ->where('timestamp', '>=', Carbon::now()->subDays($days))
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name')
            ->orderByDesc('actions_count')
            ->take($limit)
            ->get()
            ->toArray();
    }

    private function getMultipleIPConnections(): array
    {
        $threshold = config('security.suspicious_attempts.multi_ip_threshold', 3);
        $results = AuditLog::select('user_id', 'user_name', DB::raw('COUNT(DISTINCT ip_address) as ip_count'))
            ->where('timestamp', '>=', Carbon::now()->subHours(24))
            ->where('action', 'login')
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name')
            ->havingRaw('COUNT(DISTINCT ip_address) >= ?', [$threshold])
            ->get();

        return $results->map(fn ($item) => [
            'type' => 'Multiple IPs for one user',
            'user_id' => $item->user_id,
            'user_name' => $item->user_name,
            'details' => "Connected from {$item->ip_count} different IPs in 24h",
            'risk_score' => min($item->ip_count * 20, 100),
            'detected_at' => Carbon::now(),
        ])->toArray();
    }

    private function getRepeatedFailedAttempts(): array
    {
        $threshold = config('security.suspicious_attempts.failed_logins_threshold', 5);
        $results = AuditLog::select('ip_address', DB::raw('COUNT(*) as attempts'))
            ->where('timestamp', '>=', Carbon::now()->subHours(24))
            ->where('success', false)
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= ?', [$threshold])
            ->get();

        return $results->map(fn ($item) => [
            'type' => 'Repeated Failed Logins',
            'ip_address' => $item->ip_address,
            'details' => "{$item->attempts} failed attempts from this IP in 24h",
            'risk_score' => min($item->attempts * 10, 100),
            'detected_at' => Carbon::now(),
        ])->toArray();
    }

    private function getUnusualTimeAccess(): array
    {
        $results = AuditLog::with('user:id,name')
            ->where('timestamp', '>=', Carbon::now()->subDays(7))
            ->where(function ($query) {
                $query->whereTime('timestamp', '>=', '23:00:00')
                      ->orWhereTime('timestamp', '<=', '05:00:00');
            })
            ->get()
            ->groupBy('user_id');

        $activities = [];
        foreach ($results as $userId => $logs) {
            if ($logs->count() >= 3) { // At least 3 nocturnal accesses
                $activities[] = [
                    'type' => 'Unusual Hour Access',
                    'user_id' => $userId,
                    'user_name' => $logs->first()->user?->name,
                    'details' => "Nocturnal activity ({$logs->count()} actions)",
                    'risk_score' => 40,
                    'detected_at' => Carbon::now(),
                ];
            }
        }

        return $activities;
    }

    private function getMassActions(): array
    {
        $threshold = config('security.mass_action.threshold', 20);
        $window = config('security.mass_action.window_hours', 1);

        $results = AuditLog::select('user_id', 'user_name', 'action', DB::raw('COUNT(*) as action_count'))
            ->where('timestamp', '>=', Carbon::now()->subHours($window))
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name', 'action')
            ->havingRaw('COUNT(*) >= ?', [$threshold])
            ->get();

        return $results->map(fn ($item) => [
            'type' => 'Mass Actions',
            'user_id' => $item->user_id,
            'user_name' => $item->user_name,
            'details' => "{$item->action_count} '{$item->action}' actions in {$window}h",
            'risk_score' => min($item->action_count * 2, 90),
            'detected_at' => Carbon::now(),
        ])->toArray();
    }
}
