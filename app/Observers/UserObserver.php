<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    public function created(User $user)
    {
        $this->syncRole($user);
    }

    public function updated(User $user)
    {
        $this->syncRole($user);
    }

    private function syncRole(User $user)
    {
        if ($user->role) {
            // Ensure role exists in Spatie
            \Spatie\Permission\Models\Role::findOrCreate($user->role, 'web');

            // Sync role
            $user->syncRoles([$user->role]);
        }
    }
}
