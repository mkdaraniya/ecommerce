<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Exceptions\InvalidOrderStatusException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['items', 'vendor'])
            ->latest()
            ->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function show($id)
    {
        $order = auth()->user()->orders()
            ->with(['items.product', 'items.variant', 'vendor', 'payments', 'statuses', 'shippingMethod'])
            ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $order]);
    }

    public function cancel($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        if (!$order->canBeCancelled()) {
            throw new InvalidOrderStatusException('This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Order cancelled successfully']);
    }

    public function track($id)
    {
        $order = auth()->user()->orders()->with(['statuses' => fn($q) => $q->latest()])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'current_status' => $order->status,
                'status_history' => $order->statuses,
            ],
        ]);
    }
}
