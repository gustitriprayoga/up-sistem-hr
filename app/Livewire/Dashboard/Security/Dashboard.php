<?php

namespace App\Livewire\Dashboard\Security;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.dashboard')]
class Dashboard extends Component
{
    use WithPagination;

    public string $period = '7d'; // 7d, 30d, 90d

    protected $queryString = ['period' => ['except' => '7d']];

    public function updatedPeriod(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $days = match($this->period) {
            '30d' => 30,
            '90d' => 90,
            default => 7,
        };

        $startDate = Carbon::now()->subDays($days);

        // Login attempts from activity log or custom table
        $loginStats = $this->getLoginStats($startDate);
        $recentActivities = $this->getRecentActivities($startDate);
        $suspiciousIps = $this->getSuspiciousIps($startDate);

        return view('livewire.dashboard.security.dashboard', [
            'loginStats' => $loginStats,
            'recentActivities' => $recentActivities,
            'suspiciousIps' => $suspiciousIps,
            'period' => $this->period,
        ]);
    }

    protected function getLoginStats(Carbon $startDate): array
    {
        // Get login events from activity log
        $logins = DB::table('activity_log')
            ->where('description', 'like', '%login%')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN properties->"$.success" = true THEN 1 ELSE 0 END) as success'),
                DB::raw('SUM(CASE WHEN properties->"$.success" = false THEN 1 ELSE 0 END) as failed')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'total_logins' => $logins->sum('total'),
            'successful' => $logins->sum('success'),
            'failed' => $logins->sum('failed'),
            'daily' => $logins,
        ];
    }

    protected function getRecentActivities(Carbon $startDate)
    {
        return DB::table('activity_log')
            ->leftJoin('users', 'activity_log.causer_id', '=', 'users.id')
            ->where('activity_log.created_at', '>=', $startDate)
            ->where(function($q) {
                $q->where('activity_log.description', 'like', '%login%')
                  ->orWhere('activity_log.event', 'deleted');
            })
            ->select(
                'activity_log.*',
                'users.name as causer_name'
            )
            ->orderBy('activity_log.created_at', 'desc')
            ->paginate(15);
    }

    protected function getSuspiciousIps(Carbon $startDate): array
    {
        // Find IPs with multiple failed login attempts
        $suspicious = DB::table('activity_log')
            ->where('description', 'like', '%login%')
            ->where('properties->"$.success', false)
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw("properties->>'$.ip' as ip"),
                DB::raw('COUNT(*) as attempts')
            )
            ->groupBy('ip')
            ->having('attempts', '>=', 3)
            ->orderByDesc('attempts')
            ->limit(10)
            ->get();

        return $suspicious->toArray();
    }

    public function blockIp(string $ip): void
    {
        // Store blocked IP in cache or database
        $blocked = cache()->get('blocked_ips', []);
        $blocked[$ip] = [
            'blocked_at' => now(),
            'blocked_by' => auth()->id(),
        ];
        cache()->put('blocked_ips', $blocked, now()->addDays(30));

        $this->dispatch('alert', ['type' => 'success', 'message' => "IP {$ip} berhasil diblokir."]);
    }

    public function unblockIp(string $ip): void
    {
        $blocked = cache()->get('blocked_ips', []);
        unset($blocked[$ip]);
        cache()->put('blocked_ips', $blocked, now()->addDays(30));

        $this->dispatch('alert', ['type' => 'success', 'message' => "IP {$ip} berhasil di-unblock."]);
    }
}
