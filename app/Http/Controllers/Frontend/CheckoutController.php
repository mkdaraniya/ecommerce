<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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

    public function index()
    {
        $cart = $this->cartService->getCart();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $user = auth()->user();
        $addresses = $user ? $user->addresses : collect();
        $shippingMethods = \App\Models\ShippingMethod::active()->with('rates')->get();

        return view('frontend.checkout.index', compact('cart', 'addresses', 'shippingMethods'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'nullable|exists:addresses,id',
            'billing_address_id' => 'nullable|exists:addresses,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'payment_method' => 'required|string|in:stripe,paypal,cod,bank_transfer',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $order = $this->checkoutService->process($request->all());
            return redirect()->route('checkout.success', $order->id);
        } catch (\Exception $e) {
            return back()->withErrors(['checkout' => $e->getMessage()])->withInput();
        }
    }

    public function success($orderId)
    {
        $order = \App\Models\Order::with(['items', 'payments'])->findOrFail($orderId);
        return view('frontend.checkout.success', compact('order'));
    }

    public function cancel()
    {
        return view('frontend.checkout.index');
    }
}
