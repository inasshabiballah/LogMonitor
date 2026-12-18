<?php

namespace App\Console\Commands;

use App\Models\IpScore;
use App\Models\ScoreEvent;
use App\Services\RiskScorer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DecayScores extends Command
{
    protected $signature = 'scores:decay';

    protected $description = 'Diminue le score des IP inactives';

    public function handle(RiskScorer $scorer): int
    {
        $points  = (int) config('logmonitor.decay.points_per_hour', 10);
        $updated = 0;

        IpScore::whereNotIn('status', ['whitelisted', 'blocked'])
            ->where('score', '>', 0)
            ->where('last_event_at', '<', now()->subHour())
            ->chunkById(100, function ($scores) use ($points, $scorer, &$updated) {

                foreach ($scores as $score) {

                    DB::transaction(function () use ($score, $points, $scorer) {
                        $removed = min($points, $score->score);

                        $score->decrement('score', $removed);
                        $score->refresh();

                        ScoreEvent::create([
                            'ip_address' => $score->ip_address,
                            'rule_name'  => 'decay',
                            'points'     => -$removed,
                            'reason'     => 'Décroissance automatique (aucun événement depuis 1 heure)',
                        ]);

                        $scorer->updateStatus($score);
                    });

                    $updated++;
                }
            });

        $this->info("Décroissance terminée : $updated IP mises à jour.");

        return self::SUCCESS;
    }
}