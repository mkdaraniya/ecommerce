<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with(['roles', 'vendor']);
            return $this->getUserDataTable($query, $request);
        }

        return view('admin.users.index');
    }

    protected function getUserDataTable($query, Request $request)
    {
        $currentUser = auth()->user();
        $isOwner = $currentUser && $currentUser->email === 'mkdaraniya@gmail.com';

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
                  ->orWhere('email', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'name', 'email', 'status', 'created_at'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($user) use ($isOwner) {
            $rolesHtml = '';
            foreach ($user->roles as $role) {
                $color = $role->name === 'admin' ? 'danger' : ($role->name === 'vendor' ? 'success' : 'info');
                $rolesHtml .= '<span class="badge bg-' . $color . ' badge-status me-1">' . ucfirst($role->name) . '</span>';
            }

            $statusColors = ['active' => 'success', 'suspended' => 'danger', 'inactive' => 'secondary'];
            $statusColor = $statusColors[$user->status] ?? 'secondary';

            $actions = '<div class="d-flex gap-1 justify-content-center">';
            if ($isOwner) {
                $actions .= '<button class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.users.edit', $user->id) . '" data-title="Edit User" title="Edit"><i class="bi bi-pencil"></i></button>';
                $actions .= '<button class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.users.destroy', $user->id) . '" data-table="users-table" data-message="Delete this user permanently?" title="Delete"><i class="bi bi-trash"></i></button>';
            }
            $actions .= '</div>';

            return [
                'id' => $user->id,
                'name' => '<div class="d-flex align-items-center gap-2"><div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:12px;">' . substr($user->name, 0, 1) . '</div><span class="fw-semibold">' . e($user->name) . '</span></div>',
                'email' => $user->email,
                'role' => $rolesHtml ?: '-',
                'status' => '<span class="badge bg-' . $statusColor . ' badge-status">' . ucfirst($user->status) . '</span>',
                'orders' => $user->orders_count ?? 0,
                'joined' => $user->created_at ? $user->created_at->format('M d, Y') : '-',
                'actions' => $actions,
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
        $this->authorizeUserManagement();
        return $this->tryCatch(function () {
            $roles = Role::all();
            $html = view('admin.users.form', compact('roles'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        $this->authorizeUserManagement();
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'nullable|string|max:20',
                'password' => 'required|string|min:8|confirmed',
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            if ($request->filled('roles')) {
                $user->roles()->sync($request->roles);
            }

            return $this->successResponse($user, 'User created successfully');
        });
    }

    public function edit($id)
    {
        $this->authorizeUserManagement();
        return $this->tryCatch(function () use ($id) {
            $user = User::with('roles')->findOrFail($id);
            $roles = Role::all();
            $userRole = $user->roles->first()?->name ?? '';
            $html = view('admin.users.form', compact('user', 'roles', 'userRole'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        $this->authorizeUserManagement();
        return $this->tryCatch(function () use ($request, $id) {
            $user = User::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'nullable|string|max:20',
                'password' => 'nullable|string|min:8|confirmed',
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
                'status' => 'nullable|in:active,inactive,suspended',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $user->update($request->only(['name', 'email', 'phone', 'status']));

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            if ($request->has('roles')) {
                $user->roles()->sync($request->roles);
            }

            return $this->successResponse($user, 'User updated successfully');
        });
    }

    public function destroy($id)
    {
        $this->authorizeUserManagement();
        return $this->tryCatch(function () use ($id) {
            $user = User::findOrFail($id);
            if ($user->isAdmin() && User::whereHas('roles', fn($q) => $q->where('slug', 'super-admin'))->count() <= 1) {
                return $this->errorResponse('Cannot delete the last admin user', 400);
            }
            $user->delete();
            return $this->successResponse(null, 'User deleted successfully');
        });
    }

    protected function authorizeUserManagement()
    {
        if (auth()->user()?->email !== 'mkdaraniya@gmail.com') {
            abort(403, 'User management is restricted to the demo owner only.');
        }
    }
}
