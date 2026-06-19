<?php

namespace App\Listeners;

use App\Events\UserLoggedIn;
use App\Models\ActivityLog;

class LogUserActivity
{
    public function handle(UserLoggedIn $event): void
    {
        ActivityLog::create([
            'user_id' => $event->user->id,
            'type' => 'login',
            'description' => 'User logged in',
            'ip_address' => $event->ip,
            'user_agent' => $event->userAgent,
        ]);

        $event->user->update([
            'last_login_at' => now(),
            'last_login_ip' => $event->ip,
        ]);
    }
}
