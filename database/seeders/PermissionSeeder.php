<?php

namespace Database\Seeders;

use App\Enums\CoreRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Permission actions per module, named "<module>.<action>".
     */
    public const PERMISSIONS = [
        'employees' => ['view', 'profile.view', 'sensitive.view', 'create', 'edit', 'delete'],
        'departments' => ['view', 'create', 'edit', 'delete'],
        'positions' => ['view', 'create', 'edit', 'delete'],
        'teams' => ['view', 'create', 'edit', 'delete', 'members.manage'],
        'projects' => ['view', 'create', 'edit', 'delete'],
        'leave_types' => ['view', 'create', 'edit', 'delete'],
        'leave_policies' => ['view', 'create', 'edit', 'delete'],
        'leave_applications' => ['view', 'create', 'approve', 'reject', 'cancel', 'view_subordinates', 'view_all'],
        'leave_balances' => ['view', 'edit'],
        'roles' => ['view', 'create', 'edit', 'delete'],
        'activity_logs' => ['view'],
    ];

    /**
     * Initial permissions of the core roles other than Admin, which gets every permission.
     */
    public const CORE_ROLE_PERMISSIONS = [
        'Manager' => [
            'employees.view',
            'employees.profile.view',
            'departments.view',
            'positions.view',
            'teams.view',
            'teams.members.manage',
            'projects.view',
            'leave_applications.view',
            'leave_applications.create',
            'leave_applications.approve',
            'leave_applications.reject',
            'leave_applications.cancel',
            'leave_applications.view_all',
            'leave_balances.view',
        ],
        'Leader' => [
            'employees.view',
            'teams.view',
            'teams.create',
            'teams.edit',
            'employees.profile.view',
            'leave_applications.view',
            'leave_applications.create',
            'leave_applications.approve',
            'leave_applications.reject',
            'leave_applications.cancel',
            'leave_applications.view_subordinates',
        ],
        'Employee' => [
            'employees.view',
            'leave_applications.view',
            'leave_applications.create',
            'leave_applications.cancel',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = [];
        $newPermissions = [];

        foreach (self::PERMISSIONS as $module => $actions) {
            foreach ($actions as $action) {
                $permission = Permission::findOrCreate("{$module}.{$action}", 'web');
                $allPermissions[] = $permission->name;

                if ($permission->wasRecentlyCreated) {
                    $newPermissions[] = $permission->name;
                }
            }
        }

        foreach (CoreRole::cases() as $coreRole) {
            $role = Role::firstOrCreate(['name' => $coreRole->value, 'guard_name' => 'web']);
            $initialPermissions = $this->initialPermissions($coreRole, $allPermissions);

            if ($role->wasRecentlyCreated) {
                $role->syncPermissions($initialPermissions);

                continue;
            }

            // An existing core role receives only permissions added to the catalog since the last run,
            // so permissions removed from it on the role screen are not granted again.
            $role->givePermissionTo(array_values(array_intersect($initialPermissions, $newPermissions)));
        }
    }

    private function initialPermissions(CoreRole $coreRole, array $allPermissions): array
    {
        return match ($coreRole) {
            CoreRole::ADMIN => $allPermissions,
            CoreRole::HR_MANAGER => array_values(array_filter(
                $allPermissions,
                fn (string $permission): bool => ! str_starts_with($permission, 'roles.'),
            )),
            default => self::CORE_ROLE_PERMISSIONS[$coreRole->value],
        };
    }
}
