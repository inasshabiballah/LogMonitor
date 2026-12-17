<?php

namespace Tests\Feature;

use App\Models\IpScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlockedIpTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocked_ip_gets_403(): void
    {
        IpScore::create([
            'ip_address' => '192.0.2.20',
            'score' => 80,
            'status' => 'blocked',
            'blocked_at' => now(),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
            ->get('/login')
            ->assertForbidden();
    }

    public function test_other_ip_is_not_blocked(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.99'])
            ->get('/login')
            ->assertOk();
    }
}