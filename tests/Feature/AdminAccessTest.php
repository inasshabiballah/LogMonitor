<?php

namespace Tests\Feature;

use App\Models\IpScore;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_normal_user_gets_403(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        foreach (['/admin/dashboard', '/admin/logs', '/admin/ips'] as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['/admin/dashboard', '/admin/logs', '/admin/ips'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_can_block_an_ip_and_action_is_logged(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Chef Admin']);
        $ip = IpScore::create(['ip_address' => '192.0.2.10', 'score' => 5, 'status' => 'normal']);

        $this->actingAs($admin)->post(route('admin.ips.block', $ip))->assertRedirect();

        $this->assertDatabaseHas('ip_scores', ['ip_address' => '192.0.2.10', 'status' => 'blocked']);
        $this->assertDatabaseHas('score_events', [
            'ip_address' => '192.0.2.10',
            'rule_name'  => 'manual_block',
            'reason'     => 'Blocage manuel par Chef Admin',
        ]);
    }

    public function test_whitelisted_ip_cannot_be_blocked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ip = IpScore::create(['ip_address' => '192.0.2.10', 'score' => 0, 'status' => 'whitelisted']);

        $this->actingAs($admin)->post(route('admin.ips.block', $ip))->assertForbidden();

        $this->assertDatabaseHas('ip_scores', ['status' => 'whitelisted']);
    }

    public function test_normal_user_cannot_block_an_ip(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $ip = IpScore::create(['ip_address' => '192.0.2.10', 'score' => 5, 'status' => 'normal']);

        $this->actingAs($user)->post(route('admin.ips.block', $ip))->assertForbidden();

        $this->assertDatabaseHas('ip_scores', ['status' => 'normal']);
    }
}