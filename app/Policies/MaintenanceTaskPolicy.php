<?php

namespace App\Policies;

use App\Models\MaintenanceTask;
use App\Models\User;

class MaintenanceTaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageFacilities() || $user->isMaintenance();
    }

    public function view(User $user, MaintenanceTask $task): bool
    {
        if ($user->canManageFacilities()) {
            return true;
        }

        return $user->isMaintenance() && $task->assigned_to === $user->id;
    }

    public function updateStatus(User $user, MaintenanceTask $task): bool
    {
        if ($user->canManageFacilities()) {
            return true;
        }

        return $user->isMaintenance() && $task->assigned_to === $user->id;
    }

    public function complete(User $user, MaintenanceTask $task): bool
    {
        if ($user->canManageFacilities()) {
            return true;
        }

        return $user->isMaintenance() && $task->assigned_to === $user->id;
    }

    public function verify(User $user): bool
    {
        return $user->canManageFacilities();
    }
}
