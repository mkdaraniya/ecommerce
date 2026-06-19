<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;

    public function __construct(CartService $cartService, CheckoutService $checkoutService)
    {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'nullable|exists:addresses,id',
            'billing_address_id' => 'nullable|exists:addresses,id',
            'shipping_method_id' => 'nullable|exists:shipping_methods,id',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $order = $this->checkoutService->process($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => ['order_id' => $order->id, 'order_number' => $order->order_number],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function success($orderId)
    {
        $order = Order::with(['items.product', 'payments', 'vendor'])->findOrFail($orderId);
        return response()->json(['success' => true, 'data' => $order]);
    }
}
