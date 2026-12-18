<?php

namespace App\Console\Commands;

use App\Models\IpScore;
use App\Models\ScoreEvent;
use App\Services\RiskScorer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SimulateLogs extends Command
{
    protected $signature = 'scores:simulate {--ip=192.0.2.20 : IP fictive à utiliser}';

    protected $description = 'Injecte des événements de test pour une IP fictive';

    public function handle(RiskScorer $scorer): int
    {
        $ip = $this->option('ip');

        // On refuse les IP de confiance : elles ne reçoivent jamais de points
        if (in_array($ip, config('logmonitor.whitelist', []), true)) {
            $this->error("$ip est dans la liste blanche : choisis une autre IP.");
            return self::FAILURE;
        }

        // Repartir de zéro
        IpScore::where('ip_address', $ip)->delete();
        ScoreEvent::where('ip_address', $ip)->delete();
        Cache::forget('blocked_ip:' . $ip);

        $steps = [
            ['failed_login',      5,  'Simulation : échec de connexion'],
            ['failed_login',      5,  'Simulation : échec de connexion'],
            ['unknown_account',   10, 'Simulation : identifiant inexistant'],
            ['multiple_failures', 30, 'Simulation : plusieurs échecs en 10 minutes'],
            ['multiple_accounts', 40, 'Simulation : plusieurs identifiants essayés'],
        ];

        foreach ($steps as [$rule, $points, $reason]) {
            $scorer->addPoints($ip, $rule, $points, $reason);

            $current = IpScore::where('ip_address', $ip)->first();
            $this->line(sprintf('%-18s +%-3d => score %-3d statut %s',
                $rule, $points, $current->score, $current->status));
        }

        $this->info("Simulation terminée pour $ip. Ouvre /admin/ips pour voir le résultat.");

        return self::SUCCESS;
    }
}