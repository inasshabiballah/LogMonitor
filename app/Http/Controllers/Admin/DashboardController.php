<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpScore;
use App\Models\LoginLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLogs  = LoginLog::count();
        $successful = LoginLog::where('status', 'success')->count();
        $failed     = LoginLog::where('status', 'failed')->count();

        $blockedIps = IpScore::where('status', 'blocked')->count();
        $watchedIps = IpScore::where('status', 'watched')->count();

        $topIps     = IpScore::orderByDesc('score')->take(5)->get();
        $latestLogs = LoginLog::latest('logged_at')->take(5)->get();

        // Pourcentages pour le graphique (évite la division par zéro)
        $successPct = $totalLogs > 0 ? round($successful / $totalLogs * 100) : 0;
        $failedPct  = $totalLogs > 0 ? round($failed / $totalLogs * 100) : 0;

        return view('admin.dashboard', compact(
            'totalLogs', 'successful', 'failed',
            'blockedIps', 'watchedIps',
            'topIps', 'latestLogs',
            'successPct', 'failedPct'
        ));
    }
}