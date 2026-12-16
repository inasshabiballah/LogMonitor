<?php

namespace App\Listeners;

use App\Services\LoginLogger;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        app(LoginLogger::class)->log('success', $event->user);
    }
}