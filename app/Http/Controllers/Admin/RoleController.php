<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getRoleDataTable(Role::withCount(['users', 'permissions']), $request);
        }

        return view('admin.roles.index');
    }

    protected function getRoleDataTable($query, Request $request)
    {
        $draw = $request->get('draw', 1);
        $start = $request->get('start', 0);
        $length = $request->get('length', 25);
        $order = $request->get('order', []);
        $search = $request->get('search', []);
        $searchValue = $search['value'] ?? '';

        $recordsTotal = $query->count();

        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                  ->orWhere('description', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'name', 'description', 'users_count', 'permissions_count'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => '<span class="fw-semibold">' . e($role->name) . '</span>' . ($role->is_system ? ' <span class="badge bg-warning text-dark badge-status">System</span>' : ''),
                'description' => e($role->description ?: '-'),
                'users_count' => $role->users_count ?? 0,
                'permissions_count' => $role->permissions_count ?? 0,
                'actions' => $this->getActionButtons(
                    route('admin.roles.edit', $role->id),
                    $role->is_system ? null : route('admin.roles.destroy', $role->id)
                ),
            ];
        });

        return response()->json([
            'draw' => (int) $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ]);
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $permissions = Permission::all()->groupBy('module');
            $rolePermissions = [];
            $html = view('admin.roles.form', compact('permissions', 'rolePermissions'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'name' => 'required|string|max:255|unique:roles',
                'description' => 'nullable|string|max:500',
                'permissions' => 'nullable|array',
                'permissions.*' => 'exists:permissions,id',
            ]);

            $role = Role::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'is_system' => false,
            ]);

            if ($request->filled('permissions')) {
                $role->permissions()->sync($request->permissions);
            }

            return $this->successResponse($role, 'Role created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $role = Role::with('permissions')->findOrFail($id);
            $permissions = Permission::all()->groupBy('module');
            $rolePermissions = $role->permissions->pluck('id')->toArray();
            $html = view('admin.roles.form', compact('role', 'permissions', 'rolePermissions'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $role = Role::findOrFail($id);

            if ($role->is_system) {
                return $this->errorResponse('System roles cannot be modified', 400);
            }

            $data = $request->validate([
                'name' => 'required|string|max:255|unique:roles,name,' . $id,
                'description' => 'nullable|string|max:500',
                'permissions' => 'nullable|array',
                'permissions.*' => 'exists:permissions,id',
            ]);

            $role->update([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
            ]);

            if ($request->has('permissions')) {
                $role->permissions()->sync($request->permissions);
            } else {
                $role->permissions()->sync([]);
            }

            return $this->successResponse($role, 'Role updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $role = Role::findOrFail($id);

            if ($role->is_system) {
                return $this->errorResponse('System roles cannot be deleted', 400);
            }

            $role->users()->detach();
            $role->permissions()->detach();
            $role->delete();

            return $this->successResponse(null, 'Role deleted successfully');
        });
    }
}
