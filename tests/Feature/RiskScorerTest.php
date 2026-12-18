<?php

namespace Tests\Feature;

use App\Models\IpScore;
use App\Models\LoginLog;
use App\Models\ScoreEvent;
use App\Services\RiskScorer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RiskScorerTest extends TestCase
{
    use RefreshDatabase;

    private const IP = '192.0.2.20';

    protected function setUp(): void
    {
        parent::setUp();

        // On fige l'heure à midi : les règles "heure inhabituelle" ne perturbent pas les tests
        $this->travelTo(Carbon::parse('2026-01-15 12:00:00'));
    }

    private function scorer(): RiskScorer
    {
        return app(RiskScorer::class);
    }

    private function ipWithScore(int $score, string $status = 'normal'): IpScore
    {
        return IpScore::create([
            'ip_address' => self::IP,
            'score'      => $score,
            'status'     => $status,
        ]);
    }

    private function makeLog(string $status, string $email = 'test@test.com', ?string $userAgent = 'Mozilla/5.0'): LoginLog
    {
        return LoginLog::create([
            'user_id'        => null,
            'username_tried' => $email,
            'status'         => $status,
            'ip_address'     => self::IP,
            'user_agent'     => $userAgent,
            'failure_reason' => $status === 'failed' ? 'Identifiants invalides' : null,
            'logged_at'      => now(),
        ]);
    }

    // ---------- Points et seuils ----------

    public function test_failed_login_adds_points_and_creates_event(): void
    {
        $this->scorer()->addPoints(self::IP, 'failed_login', 5, 'Test');

        $this->assertDatabaseHas('ip_scores', [
            'ip_address' => self::IP, 'score' => 5, 'status' => 'normal',
        ]);
        $this->assertDatabaseHas('score_events', [
            'ip_address' => self::IP, 'rule_name' => 'failed_login', 'points' => 5,
        ]);
    }

    public function test_score_29_is_normal(): void
    {
        $this->ipWithScore(24);
        $this->scorer()->addPoints(self::IP, 'test', 5, 'Test');

        $this->assertDatabaseHas('ip_scores', ['score' => 29, 'status' => 'normal']);
    }

    public function test_score_30_is_watched(): void
    {
        $this->ipWithScore(25);
        $this->scorer()->addPoints(self::IP, 'test', 5, 'Test');

        $this->assertDatabaseHas('ip_scores', ['score' => 30, 'status' => 'watched']);
    }

    public function test_score_70_is_still_watched(): void
    {
        $this->ipWithScore(65);
        $this->scorer()->addPoints(self::IP, 'test', 5, 'Test');

        $this->assertDatabaseHas('ip_scores', ['score' => 70, 'status' => 'watched']);
    }

    public function test_score_71_is_blocked(): void
    {
        $this->ipWithScore(70, 'watched');
        $this->scorer()->addPoints(self::IP, 'test', 1, 'Test');

        $ip = IpScore::where('ip_address', self::IP)->first();

        $this->assertSame(71, $ip->score);
        $this->assertSame('blocked', $ip->status);
        $this->assertNotNull($ip->blocked_at);
    }

    // ---------- Liste blanche et blocage ----------

    public function test_whitelisted_config_ip_gets_no_points(): void
    {
        config(['logmonitor.whitelist' => [self::IP]]);

        $this->scorer()->addPoints(self::IP, 'failed_login', 5, 'Test');

        $this->assertDatabaseCount('ip_scores', 0);
        $this->assertDatabaseCount('score_events', 0);
    }

    public function test_whitelisted_status_in_database_gets_no_points(): void
    {
        $this->ipWithScore(0, 'whitelisted');

        $this->scorer()->addPoints(self::IP, 'failed_login', 100, 'Test');

        $this->assertDatabaseHas('ip_scores', ['score' => 0, 'status' => 'whitelisted']);
    }

    public function test_blocked_ip_stays_blocked_when_score_is_low(): void
    {
        $ip = $this->ipWithScore(80, 'blocked');

        $ip->score = 0;
        $ip->save();
        $this->scorer()->updateStatus($ip);

        $this->assertSame('blocked', $ip->fresh()->status);
    }

    // ---------- Règles ----------

    public function test_unknown_account_adds_two_events(): void
    {
        $this->scorer()->analyze($this->makeLog('failed'));

        $this->assertSame(15, IpScore::where('ip_address', self::IP)->first()->score);
        $this->assertDatabaseHas('score_events', ['rule_name' => 'failed_login']);
        $this->assertDatabaseHas('score_events', ['rule_name' => 'unknown_account']);
    }

    public function test_five_failures_block_ip_and_trigger_multiple_failures_once(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->scorer()->analyze($this->makeLog('failed'));
        }

        $ip = IpScore::where('ip_address', self::IP)->first();

        // 5 x 15 = 75, puis +30 de multiple_failures = 105
        $this->assertSame(105, $ip->score);
        $this->assertSame('blocked', $ip->status);

        // Un 6e échec ne doit PAS redéclencher multiple_failures
        $this->scorer()->analyze($this->makeLog('failed'));

        $this->assertSame(1, ScoreEvent::where('rule_name', 'multiple_failures')->count());
    }

    public function test_three_different_accounts_trigger_multiple_accounts_once(): void
    {
        foreach (['a@test.com', 'b@test.com', 'c@test.com'] as $email) {
            $this->scorer()->analyze($this->makeLog('failed', $email));
        }

        $this->assertSame(1, ScoreEvent::where('rule_name', 'multiple_accounts')->count());
        $this->assertSame(85, IpScore::where('ip_address', self::IP)->first()->score);
    }

    public function test_success_after_failures_adds_25_points(): void
    {
        // 3 échecs enregistrés sans passer par le scorer
        for ($i = 0; $i < 3; $i++) {
            $this->makeLog('failed');
        }

        $this->scorer()->analyze($this->makeLog('success'));

        $this->assertDatabaseHas('score_events', [
            'rule_name' => 'success_after_failures', 'points' => 25,
        ]);
    }

    public function test_empty_user_agent_adds_points(): void
    {
        $this->scorer()->analyze($this->makeLog('success', 'a@test.com', null));

        $this->assertDatabaseHas('score_events', ['rule_name' => 'empty_user_agent', 'points' => 15]);
    }

    public function test_unusual_hour_triggers_at_3am(): void
    {
        $this->travelTo(Carbon::parse('2026-01-15 03:00:00'));

        $this->scorer()->analyze($this->makeLog('failed'));

        $this->assertDatabaseHas('score_events', ['rule_name' => 'unusual_hour']);
    }

    public function test_unusual_hour_does_not_trigger_at_noon(): void
    {
        $this->scorer()->analyze($this->makeLog('failed'));

        $this->assertDatabaseMissing('score_events', ['rule_name' => 'unusual_hour']);
    }
}