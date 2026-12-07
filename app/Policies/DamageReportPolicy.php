<?php

namespace App\Policies;

use App\Models\DamageReport;
use App\Models\User;

class DamageReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, DamageReport $report): bool
    {
        if ($user->canManageFacilities() || $user->isMaintenance()) {
            return true;
        }

        return $report->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, DamageReport $report): bool
    {
        if ($user->canManageFacilities()) {
            return true;
        }

        // Student/Teacher can only edit their own pending report
        return $report->user_id === $user->id && $report->status === DamageReport::STATUS_PENDING;
    }

    public function delete(User $user, DamageReport $report): bool
    {
        if ($user->isSystemAdmin()) {
            return true;
        }

        if ($user->isSchoolAdmin() && $report->status === DamageReport::STATUS_PENDING) {
            return true;
        }

        return false;
    }

    public function review(User $user): bool
    {
        return $user->canManageFacilities();
    }

    public function assign(User $user): bool
    {
        return $user->canManageFacilities();
    }
}
