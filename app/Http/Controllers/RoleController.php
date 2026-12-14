<?php

namespace App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Throwable;

class RoleController extends Controller
{
    public function __construct(
        private readonly RoleService $roleService,
    ) {}

    public function index(): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->withCount(['users', 'permissions'])
            ->orderBy('name')
            ->get();
        return view('roles.index', [
            'roles' => $roles,
        ]);
    }

    public function create(): View
    {
        return view('roles.create', [
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        try {
            $this->roleService->create(
                $request->validated('name'),
                $request->validated('permissions', []),
            );

            return redirect()
                ->route('roles.index')
                ->with('success', __('common.messages.created'));
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withInput()
                ->with('error', __('common.messages.create_failed'));
        }
    }

    public function edit(Role $role): View
    {
        return view('roles.edit', [
            'role' => $role,
            'permissionGroups' => $this->permissionGroups(),
            'rolePermissions' => $role->permissions()->pluck('name')->all(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        try {
            $this->roleService->update(
                $role,
                $request->validated('name'),
                $request->validated('permissions', []),
            );

            return redirect()
                ->route('roles.edit', $role)
                ->with('success', __('common.messages.updated'));
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withInput()
                ->with('error', __('common.messages.update_failed'));
        }
    }

    public function destroy(Role $role): RedirectResponse
    {
        try {
            $this->roleService->delete($role);

            return redirect()
                ->route('roles.index')
                ->with('success', __('common.messages.deleted'));
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', __('common.messages.delete_failed'));
        }
    }

    /**
     * Permissions grouped by module, the part of the name before the first dot.
     */
    private function permissionGroups(): Collection
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Permission $permission): string => Str::before($permission->name, '.'));
    }
}
