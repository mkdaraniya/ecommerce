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

            if (isset($data['shipping_address_id'])) {
                $shippingAddress = auth()->user()->addresses()->find($data['shipping_address_id']);
            }
            if (isset($data['billing_address_id'])) {
                $billingAddress = auth()->user()->addresses()->find($data['billing_address_id']);
            }

            $orderData = [
                'user_id' => auth()->id(),
                'vendor_id' => $cart->items->first()->vendor_id,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'subtotal' => $cart->subtotal,
                'discount' => $cart->discount,
                'shipping_cost' => $cart->shipping ?? 0,
                'tax' => $cart->tax,
                'total' => $cart->total,
                'currency' => session('currency', config('marketplace.currency.default')),
                'notes' => $data['notes'] ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'placed_at' => now(),
            ];

            if ($cart->coupon_id) {
                $orderData['coupon_id'] = $cart->coupon_id;
            }
            if ($shippingAddress) {
                $orderData['shipping_address_id'] = $shippingAddress->id;
            }
            if ($billingAddress) {
                $orderData['billing_address_id'] = $billingAddress->id;
            }
            if (isset($data['shipping_method_id'])) {
                $orderData['shipping_method_id'] = $data['shipping_method_id'];
            }

            $order = Order::create($orderData);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'vendor_id' => $item->vendor_id,
                    'variant_id' => $item->variant_id,
                    'name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                    'tax' => $item->tax,
                    'total' => $item->total,
                    'commission_rate' => $item->vendor->commission_rate ?? config('marketplace.vendor_commission.default_rate'),
                    'is_shippable' => $item->product->type !== 'virtual' && $item->product->type !== 'downloadable',
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'vendor_id' => $order->vendor_id,
                'amount' => $order->total,
                'fee' => 0,
                'net_amount' => $order->total,
                'currency' => $order->currency,
                'status' => 'pending',
                'notes' => 'Payment via ' . ($data['payment_method'] ?? 'unknown'),
            ]);

            event(new OrderPlaced($order));

            return $order;
        });
    }

    protected function validateStock($cart): void
    {
        foreach ($cart->items as $item) {
            $product = $item->product;
            if ($product->track_inventory && $item->quantity > $product->stock_quantity) {
                throw new InsufficientStockException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
            }
        }
    }
}
