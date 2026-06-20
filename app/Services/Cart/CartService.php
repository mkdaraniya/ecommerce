<?php

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Exceptions\InvalidCouponException;
use Illuminate\Support\Str;

class CartService
{
    public function getCart(): ?Cart
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->with(['items.product.images', 'items.vendor', 'coupon'])->first();
        }

        $sessionId = session('cart_session_id');
        if ($sessionId) {
            return Cart::where('session_id', $sessionId)->with(['items.product.images', 'items.vendor', 'coupon'])->first();
        }

        return null;
    }

    public function getOrCreateCart(): Cart
    {
        $cart = $this->getCart();

        if (!$cart) {
            $data = ['expires_at' => now()->addDays(7)];
            if (auth()->check()) {
                $data['user_id'] = auth()->id();
            } else {
                $sessionId = session('cart_session_id') ?? Str::random(40);
                session(['cart_session_id' => $sessionId]);
                $data['session_id'] = $sessionId;
            }
            $cart = Cart::create($data);
        }

        return $cart->load(['items.product.images', 'items.vendor', 'coupon']);
    }

    public function recalculate(Cart $cart): void
    {
        $cart->load('items');
        $subtotal = $cart->items->sum('subtotal');
        $tax = $cart->items->sum('tax');

        $discount = 0;
        if ($cart->coupon) {
            try {
                $discount = $cart->coupon->calculateDiscount($subtotal);
            } catch (\Exception $e) {
                $cart->coupon()->dissociate();
            }
        }

        $shipping = $cart->shipping ?? 0;

        $cart->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'shipping_total' => $shipping,
            'tax_total' => $tax,
            'total' => max(0, $subtotal - $discount + $shipping + $tax),
        ]);
    }

    public function applyCoupon(Cart $cart, string $code): void
    {
        $coupon = Coupon::valid()->where('code', $code)->first();

        if (!$coupon) {
            throw new InvalidCouponException('Invalid or expired coupon code');
        }

        if ($coupon->minimum_order && $cart->subtotal < $coupon->minimum_order) {
            throw new InvalidCouponException("Minimum order amount of {$coupon->minimum_order} required");
        }

        $cart->update(['coupon_id' => $coupon->id]);
        $this->recalculate($cart);
    }

    public function removeCoupon(Cart $cart): void
    {
        $cart->update(['coupon_id' => null]);
        $this->recalculate($cart);
    }

    public function getCartCount(): int
    {
        $cart = $this->getCart();
        return $cart ? $cart->items->sum('quantity') : 0;
    }
}
