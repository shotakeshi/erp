<?php

namespace App\Services;

use App\Enums\CoreRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class RoleService extends BaseService
{
    public function create(string $name, array $permissions): Role
    {
        return DB::transaction(function () use ($name, $permissions): Role {
            $role = Role::create(['name' => $name, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);

            return $role;
        });
    }

    public function update(Role $role, string $name, array $permissions): void
    {
        if (CoreRole::isCore($role->name) && $role->name !== $name) {
            $this->fail(__('site.roles.core_role_locked'));
        }

        DB::transaction(function () use ($role, $name, $permissions): void {
            $role->update(['name' => $name]);
            $role->syncPermissions($permissions);
        });
    }

    public function delete(Role $role): void
    {
        if (CoreRole::isCore($role->name)) {
            $this->fail(__('site.roles.core_role_locked'));
        }

        if ($role->users()->exists()) {
            $this->fail(__('site.roles.has_users'));
        }

        $role->delete();
    }

    /**
     * Gives the employee's user account exactly one role, replacing any role it had.
     */
    public function assignToEmployee(Employee $employee, string $roleName, User $actor): void
    {
        $user = $employee->user;

        if ($user === null) {
            $this->fail(__('common.messages.user_not_found'));
        }

        if ($user->is($actor)) {
            $this->fail(__('common.messages.cannot_change_own_account'));
        }

        DB::transaction(fn () => $user->syncRoles([$roleName]));
    }
}
