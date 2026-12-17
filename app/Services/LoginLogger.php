<?php

namespace App\Services;

use App\Models\LoginLog;
use App\Models\User;

class LoginLogger
{
    public function log(
        string $status,
        ?User $user = null,
        ?string $username = null,
        ?string $reason = null
    ): LoginLog {
        $log = LoginLog::create([
            'user_id'        => $user?->id,
            'username_tried' => $username ?? $user?->email,
            'status'         => $status,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'failure_reason' => $reason,
            'logged_at'      => now(),
        ]);

        // Une erreur de scoring ne doit jamais empêcher une connexion
        try {
            app(RiskScorer::class)->analyze($log);
        } catch (\Throwable $e) {
            report($e);
        }

        return $log;
    }
}