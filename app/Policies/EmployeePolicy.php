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

    /**
     * Hidden system accounts show their leave balances only to themselves.
     */
    public function viewLeaveBalances(User $user, Employee $employee): bool
    {
        return $user->employee?->id === $employee->id || ! $employee->user?->isSuperAdmin();
    }

    /**
     *  Users without role management permission cannot manage accounts that have the `roles.edit` permission.
 `  */
    public function manageAccount(User $user, Employee $employee): bool
    {
        // Cho phép quản lý tài khoản của chính mình
        if ($user->employee?->id === $employee->id) {
            return true;
        }

        // Không cho phép quản lý tài khoản Super Admin
        if ($employee->user?->isSuperAdmin()) {
            return false;
        }

        // Tài khoản thường (không có roles.edit) cho phép
        if (! $employee->user?->can('roles.edit')) {
            return true;
        }

        // Đối tượng là Admin: chỉ người cũng có roles.edit mới được phép
        return $user->can('roles.edit');
    }
}
