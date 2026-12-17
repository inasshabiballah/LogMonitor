<?php

namespace App\Http\Middleware;

use App\Models\IpScore;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class BlockBlockedIps
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // Les IP de confiance ne sont jamais bloquées
        if (in_array($ip, config('logmonitor.whitelist', []), true)) {
            return $next($request);
        }

        // Résultat gardé 30 secondes pour éviter une requête SQL à chaque page
        $blocked = Cache::remember(
            'blocked_ip:' . $ip,
            now()->addSeconds(30),
            fn () => IpScore::where('ip_address', $ip)
                ->where('status', 'blocked')
                ->exists()
        );

        if ($blocked) {
            abort(403, 'Access denied: IP blocked.');
        }

        return $next($request);
    }
}