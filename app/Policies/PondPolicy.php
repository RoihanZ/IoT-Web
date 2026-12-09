<?php

namespace App\Policies;

use App\Models\User;

class PondPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'owner']);
    }

    public function update(User $user, $model): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'owner' && $model->owner_id === $user->id;
    }

    public function delete(User $user, $model): bool
    {
        return $user->role === 'admin';
    }
}
