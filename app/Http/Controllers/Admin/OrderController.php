<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Events\OrderStatusChanged;
use App\Exceptions\InvalidOrderStatusException;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with(['user', 'vendor', 'items']);

        if (request()->filled('status')) {
            $query->byStatus(request('status'));
        }
        if (request()->filled('payment_status')) {
            $query->byPaymentStatus(request('payment_status'));
        }
        if (request()->filled('vendor_id')) {
            $query->byVendor(request('vendor_id'));
        }
        if (request()->filled('search')) {
            $query->where('order_number', 'like', '%' . request('search') . '%');
        }

        $orders = $query->latest()->paginate(config('marketplace.pagination.admin_per_page'));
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
