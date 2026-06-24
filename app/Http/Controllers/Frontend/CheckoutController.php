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
        $rules = [
            'shipping_address_id' => 'nullable|exists:addresses,id',
            'billing_address_id' => 'nullable|exists:addresses,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'payment_method' => 'required|string|in:stripe,paypal,cod,bank_transfer',
            'notes' => 'nullable|string|max:1000',
        ];

        if (!$request->filled('shipping_address_id')) {
            $rules['shipping_first_name'] = 'required|string|max:255';
            $rules['shipping_last_name'] = 'required|string|max:255';
            $rules['shipping_email'] = 'required|email|max:255';
            $rules['shipping_phone'] = 'required|string|max:20';
            $rules['shipping_address_line1'] = 'required|string|max:255';
            $rules['shipping_city'] = 'required|string|max:255';
            $rules['shipping_state'] = 'required|string|max:255';
            $rules['shipping_zip'] = 'required|string|max:20';
            $rules['shipping_country'] = 'required|string|max:2';
        }

        $request->validate($rules);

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
