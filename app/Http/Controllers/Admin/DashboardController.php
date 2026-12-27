<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpScore;
use App\Models\LoginLog;
use App\Models\ScoreEvent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalLogs  = LoginLog::count();
        $successful = LoginLog::where('status', 'success')->count();
        $failed     = LoginLog::where('status', 'failed')->count();

        $blockedIps = IpScore::where('status', 'blocked')->count();
        $watchedIps = IpScore::where('status', 'watched')->count();
        $totalIps   = IpScore::count();

        $topIps     = IpScore::orderByDesc('score')->take(5)->get();
        $latestLogs = LoginLog::latest('logged_at')->take(5)->get();

        // Pourcentages (évite la division par zéro)
        $successPct = $totalLogs > 0 ? round($successful / $totalLogs * 100) : 0;
        $failedPct  = $totalLogs > 0 ? round($failed / $totalLogs * 100) : 0;

        $days = (int) $request->query('days') === 30 ? 30 : 7;

        $charts = [
            'days'     => $days,
            'activity' => $this->activityData($days),
            'risk'     => $this->riskData(),
            'top'      => $this->topData(),
            'rules'    => $this->rulesData(),
        ];

        return view('admin.dashboard', compact(
            'totalLogs', 'successful', 'failed',
            'blockedIps', 'watchedIps', 'totalIps',
            'topIps', 'latestLogs',
            'successPct', 'failedPct',
            'charts', 'days'
        ));
    }

    /** Connexions réussies / échouées par jour. */
    private function activityData(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = LoginLog::selectRaw('DATE(logged_at) as day, status, COUNT(*) as total')
            ->where('logged_at', '>=', $start)
            ->groupBy('day', 'status')
            ->get();

        $labels = [];
        $success = [];
        $failed = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key  = $date->toDateString();

            $labels[]  = $date->format('d/m');
            $success[] = (int) ($rows->first(fn ($r) => $r->day === $key && $r->status === 'success')?->total ?? 0);
            $failed[]  = (int) ($rows->first(fn ($r) => $r->day === $key && $r->status === 'failed')?->total ?? 0);
        }

        return compact('labels', 'success', 'failed');
    }

    /** Nombre d'IP par statut. */
    private function riskData(): array
    {
        $counts = IpScore::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => ['Normal', 'Watched', 'Blocked', 'Whitelisted'],
            'values' => [
                (int) ($counts['normal'] ?? 0),
                (int) ($counts['watched'] ?? 0),
                (int) ($counts['blocked'] ?? 0),
                (int) ($counts['whitelisted'] ?? 0),
            ],
        ];
    }

    /** Les 10 IP avec le score le plus élevé. */
    private function topData(): array
    {
        $rows = IpScore::where('score', '>', 0)
            ->orderByDesc('score')
            ->take(10)
            ->get(['ip_address', 'score', 'status']);

        return [
            'ips'      => $rows->pluck('ip_address')->all(),
            'scores'   => $rows->pluck('score')->map(fn ($s) => (int) $s)->all(),
            'statuses' => $rows->pluck('status')->all(),
        ];
    }

    /** Déclenchements des 7 règles de détection (lues depuis la configuration). */
    private function rulesData(): array
    {
        $names = array_keys(config('logmonitor.rules'));

        $counts = ScoreEvent::whereIn('rule_name', $names)
            ->selectRaw('rule_name, COUNT(*) as total')
            ->groupBy('rule_name')
            ->pluck('total', 'rule_name');

        return [
            'labels' => $names,
            'values' => array_map(fn ($n) => (int) ($counts[$n] ?? 0), $names),
        ];
    }
}