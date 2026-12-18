<?php

namespace App\Http\Controllers;

use App\Models\IpScore;
use App\Models\ScoreEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class IpManagementController extends Controller
{
    public function index()
    {
        $ips = IpScore::latest('updated_at')->paginate(10);

        return view('ips.index', compact('ips'));
    }

    public function show(IpScore $ip)
    {
        $events = ScoreEvent::where('ip_address', $ip->ip_address)
            ->latest()
            ->paginate(10);

        return view('ips.show', compact('ip', 'events'));
    }

    public function block(IpScore $ip)
    {
        abort_if($ip->status === 'whitelisted', 403, 'Une IP en liste blanche ne peut pas être bloquée.');

        $ip->update([
            'status'     => 'blocked',
            'blocked_at' => now(),
        ]);

        $this->recordAction($ip, 'manual_block', 'Blocage manuel');

        return back()->with('success', 'IP bloquée.');
    }

    public function unblock(IpScore $ip)
    {
        $ip->update([
            'status'     => 'normal',
            'score'      => 0,
            'blocked_at' => null,
        ]);

        $this->recordAction($ip, 'manual_unblock', 'Déblocage manuel');

        return back()->with('success', 'IP débloquée.');
    }

    public function whitelist(IpScore $ip)
    {
        $ip->update([
            'status'     => 'whitelisted',
            'blocked_at' => null,
        ]);

        $this->recordAction($ip, 'manual_whitelist', 'Ajout à la liste blanche');

        return back()->with('success', 'IP ajoutée à la liste blanche.');
    }

    public function unwhitelist(IpScore $ip)
    {
        abort_if($ip->status !== 'whitelisted', 403);

        $ip->update(['status' => 'normal', 'score' => 0]);

        $this->recordAction($ip, 'manual_unwhitelist', 'Retrait de la liste blanche');

        return back()->with('success', 'IP retirée de la liste blanche.');
    }

    /**
     * Garde une trace de l'action manuelle, avec le nom de l'administrateur.
     */
    private function recordAction(IpScore $ip, string $rule, string $label): void
    {
        ScoreEvent::create([
            'ip_address' => $ip->ip_address,
            'rule_name'  => $rule,
            'points'     => 0,
            'reason'     => $label . ' par ' . Auth::user()->name,
        ]);

        // Le middleware doit voir le nouveau statut tout de suite
        Cache::forget('blocked_ip:' . $ip->ip_address);
    }
}