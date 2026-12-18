<?php

namespace Tests\Feature;

use App\Models\IpScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DecayScoresTest extends TestCase
{
    use RefreshDatabase;

    private function makeIp(string $ip, int $score, string $status, int $hoursAgo = 3): IpScore
    {
        return IpScore::create([
            'ip_address'    => $ip,
            'score'         => $score,
            'status'        => $status,
            'last_event_at' => now()->subHours($hoursAgo),
        ]);
    }

    public function test_watched_ip_loses_10_points_and_keeps_status(): void
    {
        $this->makeIp('192.0.2.1', 50, 'watched');

        $this->artisan('scores:decay')->assertSuccessful();

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.1', 'score' => 40, 'status' => 'watched']);
        $this->assertDatabaseHas('score_events', ['ip_address' => '192.0.2.1', 'rule_name' => 'decay', 'points' => -10]);
    }

    public function test_ip_returns_to_normal_below_30(): void
    {
        $this->makeIp('192.0.2.2', 30, 'watched');

        $this->artisan('scores:decay');

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.2', 'score' => 20, 'status' => 'normal']);
    }

    public function test_score_never_goes_below_zero(): void
    {
        $this->makeIp('192.0.2.3', 5, 'normal');

        $this->artisan('scores:decay');

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.3', 'score' => 0]);
    }

    public function test_blocked_ip_is_not_decayed(): void
    {
        $this->makeIp('192.0.2.4', 80, 'blocked', 5);

        $this->artisan('scores:decay');

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.4', 'score' => 80, 'status' => 'blocked']);
    }

    public function test_whitelisted_ip_is_not_decayed(): void
    {
        $this->makeIp('192.0.2.5', 40, 'whitelisted');

        $this->artisan('scores:decay');

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.5', 'score' => 40]);
    }

    public function test_recent_event_is_not_decayed(): void
    {
        IpScore::create([
            'ip_address' => '192.0.2.6', 'score' => 50, 'status' => 'watched',
            'last_event_at' => now()->subMinutes(10),
        ]);

        $this->artisan('scores:decay');

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.6', 'score' => 50]);
    }
}