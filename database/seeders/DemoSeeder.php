<?php

namespace Database\Seeders;

use App\Models\IpScore;
use App\Models\LoginLog;
use App\Models\ScoreEvent;
use App\Services\RiskScorer;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $scorer = app(RiskScorer::class);

        // Repartir de zéro pour les IP fictives
        IpScore::where('ip_address', 'like', '192.0.2.%')->delete();
        ScoreEvent::where('ip_address', 'like', '192.0.2.%')->delete();
        LoginLog::where('ip_address', 'like', '192.0.2.%')->delete();

        // 192.0.2.10 : normale (5 points)
        $scorer->addPoints('192.0.2.10', 'failed_login', 5, 'Tentative de connexion échouée');

        // 192.0.2.20 : surveillée (45 points)
        $scorer->addPoints('192.0.2.20', 'failed_login', 5, 'Tentative de connexion échouée');
        $scorer->addPoints('192.0.2.20', 'failed_login', 5, 'Tentative de connexion échouée');
        $scorer->addPoints('192.0.2.20', 'unknown_account', 10, 'Identifiant inexistant');
        $scorer->addPoints('192.0.2.20', 'success_after_failures', 25, 'Connexion réussie après 3 échecs récents');

        // 192.0.2.30 : bloquée (90 points)
        $scorer->addPoints('192.0.2.30', 'failed_login', 5, 'Tentative de connexion échouée');
        $scorer->addPoints('192.0.2.30', 'failed_login', 5, 'Tentative de connexion échouée');
        $scorer->addPoints('192.0.2.30', 'unknown_account', 10, 'Identifiant inexistant');
        $scorer->addPoints('192.0.2.30', 'multiple_failures', 30, '5 échecs en 10 minutes');
        $scorer->addPoints('192.0.2.30', 'multiple_accounts', 40, '3 identifiants différents essayés en 10 minutes');

        // 192.0.2.40 : liste blanche
        IpScore::create([
            'ip_address' => '192.0.2.40', 'score' => 0,
            'status' => 'whitelisted', 'last_event_at' => now(),
        ]);

        // Quelques connexions pour l'historique
        $emails = ['sara@test.com', 'admin@logmonitor.test', 'inconnu@test.com', 'test@test.com'];
        foreach (range(1, 25) as $i) {
            $failed = $i % 3 !== 0;
            LoginLog::create([
                'user_id'        => null,
                'username_tried' => $emails[array_rand($emails)],
                'status'         => $failed ? 'failed' : 'success',
                'ip_address'     => '192.0.2.' . (10 * rand(1, 4)),
                'user_agent'     => 'Mozilla/5.0 (démo)',
                'failure_reason' => $failed ? 'Identifiants invalides' : null,
                'logged_at'      => now()->subMinutes($i * 7),
            ]);
        }
    }
}