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
        'employees' => ['view', 'create', 'edit', 'delete'],
        'departments' => ['view', 'create', 'edit', 'delete'],
        'positions' => ['view', 'create', 'edit', 'delete'],
        'teams' => ['view', 'create', 'edit', 'delete'],
        'projects' => ['view', 'create', 'edit', 'delete'],
        'leave_types' => ['view', 'create', 'edit', 'delete'],
        'leave_policies' => ['view', 'create', 'edit', 'delete'],
        'leave_applications' => ['view', 'create', 'approve', 'reject', 'cancel'],
        'leave_balances' => ['view', 'edit'],
        'roles' => ['view', 'create', 'edit', 'delete'],
    ];

    /**
     * Initial permissions of the core roles other than Admin, which gets every permission.
     */
    public const CORE_ROLE_PERMISSIONS = [
        'Manager' => [
            'employees.view',
            'departments.view',
            'positions.view',
            'teams.view',
            'projects.view',
            'leave_applications.view',
            'leave_applications.create',
            'leave_applications.approve',
            'leave_applications.reject',
            'leave_applications.cancel',
            'leave_balances.view',
        ],
        'Employee' => [
            'leave_applications.view',
            'leave_applications.create',
            'leave_balances.view',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = [];

        foreach (self::PERMISSIONS as $module => $actions) {
            foreach ($actions as $action) {
                $allPermissions[] = Permission::findOrCreate("{$module}.{$action}", 'web')->name;
            }
        }

        foreach (CoreRole::cases() as $coreRole) {
            $role = Role::firstOrCreate(['name' => $coreRole->value, 'guard_name' => 'web']);

            if ($role->wasRecentlyCreated) {
                $role->syncPermissions($this->initialPermissions($coreRole, $allPermissions));
            }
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
