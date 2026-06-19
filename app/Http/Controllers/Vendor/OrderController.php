<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Events\OrderStatusChanged;
use App\Exceptions\InvalidOrderStatusException;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $vendorId = auth()->user()->vendor->id;

        $orders = Order::where('vendor_id', $vendorId)
            ->with(['user', 'items'])
            ->when(request('status'), fn($q) => $q->byStatus(request('status')))
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('vendor_id', auth()->user()->vendor->id)
            ->with(['user', 'items.product', 'items.variant', 'payments', 'statuses', 'shippingMethod'])
            ->findOrFail($id);

        $allowedTransitions = config('marketplace.order.status_flow.' . $order->status, []);

        return view('vendor.orders.show', compact('order', 'allowedTransitions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);

        $request->validate([
            'status' => 'required|string|in:' . implode(',', config('marketplace.order.statuses')),
            'notes' => 'nullable|string|max:1000',
        ]);

        $allowedTransitions = config('marketplace.order.status_flow.' . $order->status, []);
        if (!in_array($request->status, $allowedTransitions)) {
            throw new InvalidOrderStatusException("Cannot change status from {$order->status} to {$request->status}");
        }

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);
        event(new OrderStatusChanged($order, $oldStatus, $request->status));

        return back()->with('success', 'Order status updated successfully');
    }
}
