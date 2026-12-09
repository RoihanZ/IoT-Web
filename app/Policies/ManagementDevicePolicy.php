<?php

namespace App\Policies;

use App\Models\ManagementDevice;
use App\Models\User;

class ManagementDevicePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'owner', 'petani']);
    }

    public function view(User $user, ManagementDevice $device): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return in_array($user->role, ['owner', 'user']) && $device->pond->owner_id === ($user->owner_id ?? $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, ManagementDevice $device): bool
    {
        // IZINKAN Admin (Semua alat) dan Owner (Alat miliknya saja)
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'owner' && $device->pond->owner_id === $user->id;
    }

    public function delete(User $user, ManagementDevice $device): bool
    {
        return $user->role === 'admin'; // Hapus tetap hanya Admin
    }
}
