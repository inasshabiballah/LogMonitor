<?php

namespace App\Listeners;

use App\Services\LoginLogger;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        app(LoginLogger::class)->log(
            'failed',
            $event->user,
            $event->credentials['email'] ?? null,
            'Identifiants invalides'
        );
    }
}