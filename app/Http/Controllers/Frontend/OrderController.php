<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Exceptions\InvalidOrderStatusException;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['items', 'vendor'])
            ->latest()
            ->paginate(config('marketplace.pagination.per_page'));

        return view('frontend.pages.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = auth()->user()->orders()
            ->with(['items.product', 'items.variant', 'vendor', 'payments', 'statuses'])
            ->findOrFail($id);

        return view('frontend.pages.order-detail', compact('order'));
    }

    public function cancel($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        if (!$order->canBeCancelled()) {
            throw new InvalidOrderStatusException('This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Order cancelled successfully');
    }

    public function returnOrder($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        if (!$order->canBeReturned()) {
            throw new InvalidOrderStatusException('This order cannot be returned.');
        }

        $order->update(['status' => 'returned', 'returned_at' => now()]);

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Return request submitted successfully');
    }
}
