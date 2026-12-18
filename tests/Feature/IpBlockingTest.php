<?php

namespace Tests\Feature;

use App\Models\IpScore;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IpBlockingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function blockedIp(): IpScore
    {
        return IpScore::create([
            'ip_address' => '192.0.2.20', 'score' => 90,
            'status' => 'blocked', 'blocked_at' => now(),
        ]);
    }

    public function test_whitelisted_config_ip_is_never_blocked(): void
    {
        config(['logmonitor.whitelist' => ['192.0.2.20']]);
        $this->blockedIp();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
            ->get('/')
            ->assertStatus(302);
    }

    public function test_unblocking_clears_the_cache(): void
    {
        $ip = $this->blockedIp();
        $admin = User::factory()->create(['role' => 'admin']);

        // 1) L'IP bloquée reçoit 403 (le résultat est mis en cache)
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
            ->get('/')
            ->assertForbidden();

        // 2) L'admin (127.0.0.1, liste blanche) la débloque
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->actingAs($admin)
            ->post(route('admin.ips.unblock', $ip))
            ->assertRedirect();

        // 3) L'IP passe immédiatement, sans attendre 30 secondes
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
            ->get('/')
            ->assertStatus(302);
    }
}