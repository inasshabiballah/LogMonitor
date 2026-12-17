<?php

namespace App\Services;

use App\Models\IpScore;
use App\Models\LoginLog;
use App\Models\ScoreEvent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RiskScorer
{
    /**
     * Analyse une tentative de connexion et applique les règles.
     */
    public function analyze(LoginLog $log): void
    {
        $ip = $log->ip_address;

        if ($this->isWhitelisted($ip)) {
            return;
        }

        $rules = config('logmonitor.rules');

        if ($log->status === 'failed') {
            $this->addPoints($ip, 'failed_login', $rules['failed_login'], 'Tentative de connexion échouée');

            if ($log->user_id === null) {
                $this->addPoints($ip, 'unknown_account', $rules['unknown_account'],
                    'Identifiant inexistant : ' . $log->username_tried);
            }

            $this->checkMultipleFailures($ip);
            $this->checkMultipleAccounts($ip);
            $this->checkUnusualHour($log);
        }

        if ($log->status === 'success') {
            $this->checkSuccessAfterFailures($ip);
        }

        $this->checkEmptyUserAgent($log);
    }

    /**
     * Ajoute des points à une IP (score + événement + statut dans une transaction).
     */
    public function addPoints(string $ip, string $rule, int $points, string $reason): void
    {
        if ($this->isWhitelisted($ip)) {
            return;
        }

        DB::transaction(function () use ($ip, $rule, $points, $reason) {

            IpScore::firstOrCreate(
                ['ip_address' => $ip],
                ['score' => 0, 'status' => 'normal']
            );

            // lockForUpdate : évite que deux requêtes modifient la même ligne en même temps
            $score = IpScore::where('ip_address', $ip)->lockForUpdate()->first();

            if ($score->status === 'whitelisted') {
                return;
            }

            $score->score += $points;
            $score->last_event_at = now();
            $score->save();

            ScoreEvent::create([
                'ip_address' => $log->ip_address,
                'rule_name' => 'multiple_failures',
                'points' => 30,
                'reason' => 'Multiple failed logins',
                
            ]);

            $this->updateStatus($score);
        });

        // Le middleware doit voir le nouveau statut tout de suite
        Cache::forget('blocked_ip:' . $ip);
    }

    /**
     * Détermine le statut selon le score.
     */
    public function updateStatus(IpScore $score): void
    {
        // Une IP en liste blanche ou bloquée ne change pas toute seule :
        // seul un administrateur peut la débloquer.
        if (in_array($score->status, ['whitelisted', 'blocked'], true)) {
            return;
        }

        $watchedLimit = config('logmonitor.thresholds.watched'); // 30
        $blockedLimit = config('logmonitor.thresholds.blocked'); // 70

        if ($score->score > $blockedLimit) {
            $score->update([
                'status'     => 'blocked',
                'blocked_at' => $score->blocked_at ?? now(),
            ]);
        } elseif ($score->score >= $watchedLimit) {
            $score->update(['status' => 'watched']);
        } else {
            $score->update(['status' => 'normal']);
        }
    }

    // ------------------------------------------------------------------
    // Règles
    // ------------------------------------------------------------------

    private function checkMultipleFailures(string $ip): void
    {
        $window = config('logmonitor.windows.failures_minutes');

        $failures = $this->recentFailures($ip, $window)->count();

        if ($failures >= config('logmonitor.windows.failures_count')
            && !$this->alreadyTriggered($ip, 'multiple_failures', $window)) {

            $this->addPoints($ip, 'multiple_failures',
                config('logmonitor.rules.multiple_failures'),
                "$failures échecs en $window minutes");
        }
    }

    private function checkMultipleAccounts(string $ip): void
    {
        $window = config('logmonitor.windows.failures_minutes');

        $accounts = $this->recentFailures($ip, $window)
            ->distinct()
            ->count('username_tried');

        if ($accounts >= config('logmonitor.windows.accounts_count')
            && !$this->alreadyTriggered($ip, 'multiple_accounts', $window)) {

            $this->addPoints($ip, 'multiple_accounts',
                config('logmonitor.rules.multiple_accounts'),
                "$accounts identifiants différents essayés en $window minutes");
        }
    }

    private function checkSuccessAfterFailures(string $ip): void
    {
        $window = config('logmonitor.windows.failures_minutes');

        $failures = $this->recentFailures($ip, $window)->count();

        if ($failures >= config('logmonitor.windows.success_after_failures_min')
            && !$this->alreadyTriggered($ip, 'success_after_failures', $window)) {

            $this->addPoints($ip, 'success_after_failures',
                config('logmonitor.rules.success_after_failures'),
                "Connexion réussie après $failures échecs récents");
        }
    }

    private function checkUnusualHour(LoginLog $log): void
    {
        $hour  = $log->logged_at->hour;
        $start = config('logmonitor.windows.unusual_hour_start');
        $end   = config('logmonitor.windows.unusual_hour_end');

        if ($hour >= $start && $hour < $end
            && !$this->alreadyTriggered($log->ip_address, 'unusual_hour',
                config('logmonitor.windows.dedup_minutes'))) {

            $this->addPoints($log->ip_address, 'unusual_hour',
                config('logmonitor.rules.unusual_hour'),
                "Tentative à une heure inhabituelle ({$hour}h)");
        }
    }

    private function checkEmptyUserAgent(LoginLog $log): void
    {
        if (blank($log->user_agent)
            && !$this->alreadyTriggered($log->ip_address, 'empty_user_agent',
                config('logmonitor.windows.dedup_minutes'))) {

            $this->addPoints($log->ip_address, 'empty_user_agent',
                config('logmonitor.rules.empty_user_agent'),
                'Requête sans user-agent');
        }
    }

    // ------------------------------------------------------------------
    // Outils
    // ------------------------------------------------------------------

    private function recentFailures(string $ip, int $minutes)
    {
        return LoginLog::where('ip_address', $ip)
            ->where('status', 'failed')
            ->where('logged_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Déduplication : la règle a-t-elle déjà été appliquée dans cette fenêtre ?
     */
    private function alreadyTriggered(string $ip, string $rule, int $minutes): bool
    {
        return ScoreEvent::where('ip_address', $ip)
            ->where('rule_name', $rule)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->exists();
    }

    private function isWhitelisted(string $ip): bool
    {
        return in_array($ip, config('logmonitor.whitelist', []), true);
    }
}