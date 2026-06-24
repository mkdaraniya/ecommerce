<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\User;
use App\Events\VendorApproved;
use App\Events\VendorRejected;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Vendor::with(['user', 'products']);
            return $this->getVendorDataTable($query, $request);
        }

        return view('admin.vendors.index');
    }

    protected function getVendorDataTable($query, Request $request)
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
                $q->where('store_name', 'like', "%{$searchValue}%")
                  ->orWhere('email', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'store_name', 'email', 'status', 'created_at'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($vendor) {
            $statusColors = ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'suspended' => 'secondary'];
            $statusColor = $statusColors[$vendor->status] ?? 'secondary';

            $actions = '<div class="d-flex gap-1 justify-content-center">';
            $actions .= '<a href="' . route('admin.vendors.show', $vendor->id) . '" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>';
            $actions .= '<button class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.vendors.edit', $vendor->id) . '" data-title="Edit Vendor" title="Edit"><i class="bi bi-pencil"></i></button>';
            if ($vendor->status === 'pending') {
                $actions .= '<form action="' . route('admin.vendors.approve', $vendor->id) . '" method="POST" class="d-inline">' . csrf_field() . '<button type="submit" class="btn btn-sm btn-outline-success" title="Approve"><i class="bi bi-check-lg"></i></button></form>';
                $actions .= '<button class="btn btn-sm btn-outline-danger" data-confirm-action data-url="' . route('admin.vendors.reject', $vendor->id) . '" data-method="POST" data-message="Reject this vendor?" title="Reject"><i class="bi bi-x-lg"></i></button>';
            }
            $actions .= '<button class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.vendors.destroy', $vendor->id) . '" data-table="vendors-table" data-message="Delete this vendor permanently?" title="Delete"><i class="bi bi-trash"></i></button>';
            $actions .= '</div>';

            return [
                'id' => $vendor->id,
                'store' => '<a href="' . route('admin.vendors.show', $vendor->id) . '" class="text-decoration-none fw-semibold">' . e($vendor->store_name) . '</a>',
                'owner' => $vendor->user->name ?? 'N/A',
                'email' => $vendor->email,
                'products' => $vendor->products_count ?? 0,
                'orders' => $vendor->orders_count ?? 0,
                'status' => '<span class="badge bg-' . $statusColor . ' badge-status">' . ucfirst($vendor->status) . '</span>',
                'joined' => $vendor->created_at ? $vendor->created_at->format('M d, Y') : '-',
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

    public function show($id)
    {
        $vendor = Vendor::with(['user', 'products', 'documents', 'bankDetails', 'payouts'])->findOrFail($id);
        return view('admin.vendors.show', compact('vendor'));
    }

    public function create()
    {
        if (!request()->ajax()) {
            return redirect()->route('admin.vendors.index');
        }
        return $this->tryCatch(function () {
            $users = User::whereDoesntHave('vendor')->get();
            $html = view('admin.vendors.form', compact('users'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'store_name' => 'required|string|max:255|unique:vendors',
                'company_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'description' => 'nullable|string',
                'commission_rate' => 'nullable|numeric|min:0|max:100',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $vendor = Vendor::create($request->all());

            return $this->successResponse($vendor, 'Vendor created successfully');
        });
    }

    public function edit($id)
    {
        if (!request()->ajax()) {
            return redirect()->route('admin.vendors.index');
        }
        return $this->tryCatch(function () use ($id) {
            $vendor = Vendor::findOrFail($id);
            $users = User::whereDoesntHave('vendor')->orWhere('id', $vendor->user_id)->get();
            $html = view('admin.vendors.form', compact('vendor', 'users'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $vendor = Vendor::findOrFail($id);

            $request->validate([
                'store_name' => 'required|string|max:255|unique:vendors,store_name,' . $id,
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'description' => 'nullable|string',
                'commission_rate' => 'nullable|numeric|min:0|max:100',
                'status' => 'nullable|in:pending,approved,rejected,suspended',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $vendor->update($request->all());

            return $this->successResponse($vendor, 'Vendor updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $vendor = Vendor::findOrFail($id);
            $vendor->delete();
            return $this->successResponse(null, 'Vendor deleted successfully');
        });
    }

    public function approve($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => 'active', 'is_verified' => true, 'verified_at' => now()]);
        event(new VendorApproved($vendor));
        return back()->with('success', 'Vendor approved successfully');
    }

    public function reject(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $request->validate(['reason' => 'nullable|string|max:1000']);
        $vendor->update(['status' => 'rejected', 'is_verified' => false]);
        event(new VendorRejected($vendor, $request->reason));
        return back()->with('success', 'Vendor rejected');
    }

    public function suspend($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => 'suspended']);
        return back()->with('success', 'Vendor suspended');
    }
}