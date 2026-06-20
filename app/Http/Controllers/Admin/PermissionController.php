<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getPermissionDataTable(Permission::query(), $request);
        }

        return view('admin.permissions.index');
    }

    protected function getPermissionDataTable($query, Request $request)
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
                  ->orWhere('slug', 'like', "%{$searchValue}%")
                  ->orWhere('module', 'like', "%{$searchValue}%")
                  ->orWhere('description', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'name', 'slug', 'module', 'description'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($permission) {
            return [
                'id' => $permission->id,
                'name' => '<span class="fw-semibold">' . e($permission->name) . '</span>',
                'slug' => '<small class="text-muted">' . e($permission->slug) . '</small>',
                'module' => '<span class="badge bg-primary badge-status">' . e($permission->module ?: 'General') . '</span>',
                'description' => $permission->description ? \Illuminate\Support\Str::limit(e($permission->description), 60) : '-',
                'actions' => $this->getActionButtons(
                    route('admin.permissions.edit', $permission->id),
                    route('admin.permissions.destroy', $permission->id)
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
            $modules = Permission::distinct()->pluck('module')->filter()->values();
            $html = view('admin.permissions.form', compact('modules'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'name' => 'required|string|max:255|unique:permissions',
                'module' => 'nullable|string|max:100',
                'description' => 'nullable|string|max:500',
            ]);

            $permission = Permission::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'module' => $data['module'] ?? null,
                'description' => $data['description'] ?? null,
            ]);

            return $this->successResponse($permission, 'Permission created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $permission = Permission::findOrFail($id);
            $modules = Permission::distinct()->pluck('module')->filter()->values();
            $html = view('admin.permissions.form', compact('permission', 'modules'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $permission = Permission::findOrFail($id);

            $data = $request->validate([
                'name' => 'required|string|max:255|unique:permissions,name,' . $id,
                'module' => 'nullable|string|max:100',
                'description' => 'nullable|string|max:500',
            ]);

            $permission->update([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'module' => $data['module'] ?? null,
                'description' => $data['description'] ?? null,
            ]);

            return $this->successResponse($permission, 'Permission updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $permission = Permission::findOrFail($id);
            $permission->roles()->detach();
            $permission->delete();
            return $this->successResponse(null, 'Permission deleted successfully');
        });
    }
}
