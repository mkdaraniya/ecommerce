<?php

namespace App\Services\Auth;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Str;

class RoleService
{
    public function assignRole(User $user, Role|string $role): void
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }

        if (!$user->roles()->where('role_id', $role->id)->exists()) {
            $user->roles()->attach($role->id);
        }
    }

    public function removeRole(User $user, Role|string $role): void
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }

        $user->roles()->detach($role->id);
    }

    public function syncPermissions(Role $role, array $permissionIds): void
    {
        $role->permissions()->sync($permissionIds);
    }

    public function userHasPermission(User $user, string $permission): bool
    {
        return $user->hasPermission($permission);
    }

    public function userHasRole(User $user, string $role): bool
    {
        return $user->hasRole($role);
    }

    public function createRole(array $data): Role
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        $role = Role::create($data);

        if (!empty($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }

    public function updateRole(Role $role, array $data): Role
    {
        $role->update($data);

        if (isset($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return $role;
    }

    public function deleteRole(Role $role): void
    {
        if ($role->is_system) {
            throw new \RuntimeException('System roles cannot be deleted.');
        }

        $role->users()->detach();
        $role->permissions()->detach();
        $role->delete();
    }

    public function getAllRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::with('permissions')->get();
    }

    public function getRoleWithPermissions(Role $role): Role
    {
        return $role->load('permissions');
    }

    public function getAllPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::all()->groupBy('module');
    }

    public function createPermission(array $data): Permission
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        return Permission::create($data);
    }

    public function assignDirectPermission(User $user, Permission|string $permission): void
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        if (!$user->permissions()->where('permission_id', $permission->id)->exists()) {
            $user->permissions()->attach($permission->id);
        }
    }

    public function removeDirectPermission(User $user, Permission|string $permission): void
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        $user->permissions()->detach($permission->id);
    }
}
