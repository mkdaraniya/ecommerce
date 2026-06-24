<?php

namespace App\Services\Checkout;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Events\OrderPlaced;
use App\Exceptions\InsufficientStockException;
use App\Services\Cart\CartService;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function process(array $data): Order
    {
        $cart = $this->cartService->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            throw new \RuntimeException('Cart is empty');
        }

        $this->validateStock($cart);

        return DB::transaction(function () use ($cart, $data) {
            $shippingAddress = null;
            $billingAddress = null;

            if (!empty($data['shipping_address_id']) && auth()->check()) {
                $shippingAddress = auth()->user()->addresses()->find($data['shipping_address_id']);
            }

            if (!$shippingAddress && !empty($data['shipping_first_name'])) {
                $shippingAddress = [
                    'first_name' => $data['shipping_first_name'] ?? '',
                    'last_name' => $data['shipping_last_name'] ?? '',
                    'email' => $data['shipping_email'] ?? '',
                    'phone' => $data['shipping_phone'] ?? '',
                    'address_line1' => $data['shipping_address_line1'] ?? '',
                    'address_line2' => $data['shipping_address_line2'] ?? '',
                    'city' => $data['shipping_city'] ?? '',
                    'state' => $data['shipping_state'] ?? '',
                    'postal_code' => $data['shipping_zip'] ?? '',
                    'country' => $data['shipping_country'] ?? '',
                ];
            }

            if (!empty($data['billing_address_id']) && auth()->check()) {
                $billingAddress = auth()->user()->addresses()->find($data['billing_address_id']);
            }

            if (!$billingAddress && !empty($data['billing_first_name'])) {
                $billingAddress = [
                    'first_name' => $data['billing_first_name'] ?? $shippingAddress['first_name'] ?? '',
                    'last_name' => $data['billing_last_name'] ?? $shippingAddress['last_name'] ?? '',
                    'email' => $data['billing_email'] ?? $shippingAddress['email'] ?? '',
                    'phone' => $data['billing_phone'] ?? $shippingAddress['phone'] ?? '',
                    'address_line1' => $data['billing_address_line1'] ?? $shippingAddress['address_line1'] ?? '',
                    'address_line2' => $data['billing_address_line2'] ?? $shippingAddress['address_line2'] ?? '',
                    'city' => $data['billing_city'] ?? $shippingAddress['city'] ?? '',
                    'state' => $data['billing_state'] ?? $shippingAddress['state'] ?? '',
                    'postal_code' => $data['billing_zip'] ?? $shippingAddress['postal_code'] ?? '',
                    'country' => $data['billing_country'] ?? $shippingAddress['country'] ?? '',
                ];
            }

            $orderData = [
                'user_id' => auth()->id(),
                'vendor_id' => $cart->items->first()->vendor_id,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'fulfillment_status' => 'pending',
                'subtotal' => $cart->subtotal,
                'discount_amount' => $cart->discount,
                'shipping_total' => $cart->shipping ?? 0,
                'tax_total' => $cart->tax,
                'total' => $cart->total,
                'grand_total' => $cart->total,
                'currency_code' => session('currency', config('marketplace.currency.default')),
                'notes' => $data['notes'] ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'placed_at' => now(),
            ];

            if ($cart->coupon_id) {
                $orderData['coupon_id'] = $cart->coupon_id;
            }
            if ($cart->coupon?->code) {
                $orderData['coupon_code'] = $cart->coupon->code;
            }
            if ($shippingAddress) {
                $orderData['shipping_address'] = $shippingAddress instanceof \App\Models\Address
                    ? $shippingAddress->toArray()
                    : $shippingAddress;
            }
            if ($billingAddress) {
                $orderData['billing_address'] = $billingAddress instanceof \App\Models\Address
                    ? $billingAddress->toArray()
                    : $billingAddress;
            }
            if (isset($data['shipping_method_id'])) {
                $orderData['shipping_method_id'] = $data['shipping_method_id'];
            }

            $order = Order::create($orderData);

            foreach ($cart->items as $item) {
                $productImage = $item->product->images->first()?->image_url;

                $variantAttributes = $item->attributes;
                if ($variantAttributes === null && $item->variant_id) {
                    $item->load('variant.attributes.attribute', 'variant.attributes.attributeValue');
                    if ($item->variant && $item->variant->attributes->count() > 0) {
                        $variantAttributes = $item->variant->attributes->mapWithKeys(function ($va) {
                            return [$va->attribute->name => $va->attributeValue->value];
                        })->toArray();
                    }
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'vendor_id' => $item->vendor_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'product_image' => $productImage,
                    'vendor_name' => $item->vendor?->store_name,
                    'variant_attributes' => $variantAttributes,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                    'tax_total' => $item->tax,
                    'total' => $item->total,
                    'is_digital' => $item->product->type === 'downloadable' || $item->product->type === 'virtual',
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'] ?? 'cod',
                'amount' => $order->total,
                'fee' => 0,
                'net_amount' => $order->total,
                'currency_code' => $order->currency_code,
                'status' => 'pending',
            ]);

            event(new OrderPlaced($order));

            return $order;
        });
    }

    protected function validateStock($cart): void
    {
        foreach ($cart->items as $item) {
            $product = $item->product;
            if ($product->track_inventory && $item->quantity > $product->stock_qty) {
                throw new InsufficientStockException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
            }
        }
    }
}
