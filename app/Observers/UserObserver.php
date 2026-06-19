<?php

namespace App\Observers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class UserObserver
{
    public function creating(User $user): void
    {
        if (empty($user->status)) {
            $user->status = true;
        }
    }

    public function created(User $user): void
    {
        if (!$user->roles()->exists()) {
            $customerRole = \App\Models\Role::where('slug', 'customer')->first();
            if ($customerRole) {
                $user->roles()->attach($customerRole->id);
            }
        }
    }

    public function updated(User $user): void
    {
        //
    }

    public function deleted(User $user): void
    {
        ActivityLog::create([
            'user_id' => $user->id,
            'type' => 'user_deleted',
            'description' => "User {$user->name} ({$user->email}) was deleted",
        ]);
    }
}
