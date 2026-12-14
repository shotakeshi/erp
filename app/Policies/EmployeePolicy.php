<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    /**
     * Hidden system accounts have no viewable profile; users always see their own profile,
     * and need employees.profile.view to see anyone else's.
     */
    public function view(User $user, Employee $employee): bool
    {
        if ($user->employee?->id === $employee->id) {
            return true;
        }

        if ($employee->user?->isSuperAdmin()) {
            return false;
        }

        return $user->can('employees.profile.view');
    }

    /**
     * Users always see their own sensitive details;
     */
    public function viewSensitive(User $user, Employee $employee): bool
    {
        if ($user->employee?->id === $employee->id) {
            return true;
        }

        return $user->can('employees.sensitive.view');
    }
}
