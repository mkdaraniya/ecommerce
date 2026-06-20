<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Events\OrderStatusChanged;
use App\Exceptions\InvalidOrderStatusException;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'vendor', 'items']);

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        if ($request->filled('payment_status')) {
            $query->byPaymentStatus($request->payment_status);
        }
        if ($request->filled('vendor_id')) {
            $query->byVendor($request->vendor_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $search = $request->search;
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['order_number', 'total', 'payment_status', 'status', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $orders = $query->paginate(config('marketplace.pagination.admin_per_page'));
        $statuses = config('marketplace.order.statuses');

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'vendor', 'items.product', 'items.variant', 'payments', 'statuses', 'shippingMethod'])->findOrFail($id);
        $statuses = config('marketplace.order.statuses');
        $allowedTransitions = config('marketplace.order.status_flow.' . $order->status, []);

        return view('admin.orders.show', compact('order', 'statuses', 'allowedTransitions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|string|in:' . implode(',', config('marketplace.order.statuses')),
            'notes' => 'nullable|string|max:1000',
        ]);

        $allowedTransitions = config('marketplace.order.status_flow.' . $order->status, []);
        if (!in_array($request->status, $allowedTransitions) && $request->status !== $order->status) {
            throw new InvalidOrderStatusException("Cannot change status from {$order->status} to {$request->status}");
        }

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        event(new OrderStatusChanged($order, $oldStatus, $request->status));

        return back()->with('success', 'Order status updated successfully');
    }

    public function invoice($id)
    {
        $order = Order::with(['user', 'items.product', 'vendor'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }
}
