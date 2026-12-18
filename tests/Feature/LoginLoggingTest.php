<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginLoggingTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_is_logged(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseHas('login_logs', [
            'user_id' => $user->id, 'username_tried' => $user->email, 'status' => 'success',
        ]);
    }

    public function test_wrong_password_is_logged_with_user_id(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'mauvais']);

        $this->assertDatabaseHas('login_logs', [
            'user_id' => $user->id, 'status' => 'failed',
        ]);
    }

    public function test_unknown_email_is_logged_with_null_user_id(): void
    {
        $this->post('/login', ['email' => 'inconnu@test.com', 'password' => 'x']);

        $this->assertDatabaseHas('login_logs', [
            'user_id' => null, 'username_tried' => 'inconnu@test.com', 'status' => 'failed',
        ]);
    }
}