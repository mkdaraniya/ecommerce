<?php

namespace App\Services\Coupon;

use App\Models\Coupon;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class CouponService
{
    public function validate(string $code, Cart $cart): Coupon
    {
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            throw new \RuntimeException('Invalid coupon code.');
        }

        if (!$coupon->status) {
            throw new \RuntimeException('This coupon is inactive.');
        }

        if ($coupon->starts_at && now()->lt($coupon->starts_at)) {
            throw new \RuntimeException('This coupon is not yet available.');
        }

        if ($coupon->expires_at && now()->gt($coupon->expires_at)) {
            throw new \RuntimeException('This coupon has expired.');
        }

        if ($coupon->usage_limit && $coupon->usage_count >= $coupon->usage_limit) {
            throw new \RuntimeException('This coupon has reached its usage limit.');
        }

        if ($coupon->usage_limit_per_user && $cart->user_id) {
            $userUsage = DB::table('order_coupons')
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $cart->user_id)
                ->count();
            if ($userUsage >= $coupon->usage_limit_per_user) {
                throw new \RuntimeException('You have already used this coupon the maximum number of times.');
            }
        }

        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        if ($coupon->minimum_order_amount > 0 && $subtotal < $coupon->minimum_order_amount) {
            throw new \RuntimeException("Minimum order amount of {$coupon->minimum_order_amount} is required.");
        }

        if ($coupon->vendor_id) {
            $hasVendorProduct = $cart->items->contains(function ($item) use ($coupon) {
                return $item->product->vendor_id === $coupon->vendor_id;
            });
            if (!$hasVendorProduct) {
                throw new \RuntimeException('This coupon is only applicable to specific vendor products.');
            }
        }

        return $coupon;
    }

    public function apply(Cart $cart, Coupon $coupon): array
    {
        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);
        $discount = $this->calculateDiscount($coupon, $subtotal);

        $cart->update([
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
        ]);

        $coupon->increment('usage_count');

        return [
            'code' => $coupon->code,
            'discount' => $discount,
            'formatted_discount' => formatPrice($discount),
        ];
    }

    public function remove(Cart $cart): void
    {
        $cart->update([
            'coupon_code' => null,
            'discount_amount' => 0,
        ]);
    }

    public function calculateDiscount(Coupon $coupon, float $total): float
    {
        if ($coupon->type === 'free_shipping') {
            return 0;
        }

        $discount = match ($coupon->type) {
            'fixed' => $coupon->value,
            'percentage' => round(($total * $coupon->value) / 100, 2),
            default => 0,
        };

        if ($coupon->max_discount_amount > 0 && $discount > $coupon->max_discount_amount) {
            $discount = $coupon->max_discount_amount;
        }

        return min($discount, $total);
    }

    public function getApplicableCoupons(Cart $cart): \Illuminate\Database\Eloquent\Collection
    {
        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        return Coupon::where('status', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function ($q) use ($subtotal) {
                $q->whereNull('minimum_order_amount')->orWhere('minimum_order_amount', '<=', $subtotal);
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('usage_count', '<', 'usage_limit');
            })
            ->get();
    }

    public function createCoupon(array $data): Coupon
    {
        return Coupon::create($data);
    }

    public function updateCoupon(Coupon $coupon, array $data): Coupon
    {
        $coupon->update($data);
        return $coupon;
    }

    public function deleteCoupon(Coupon $coupon): void
    {
        $coupon->delete();
    }
}
