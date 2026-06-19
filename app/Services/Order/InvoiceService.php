<?php

namespace App\Services\Order;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function generateInvoiceNumber(Order $order): string
    {
        $prefix = 'INV';
        $year = $order->created_at->format('Y');
        $month = $order->created_at->format('m');
        $sequence = str_pad($order->id, 6, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}{$month}-{$sequence}";
    }

    public function formatInvoiceData(Order $order): array
    {
        $order->load('items', 'shippingAddress', 'billingAddress', 'user', 'payments');

        return [
            'invoice_number' => $this->generateInvoiceNumber($order),
            'order_number' => $order->order_number,
            'order_date' => $order->created_at->format('d M Y'),
            'due_date' => $order->created_at->addDays(30)->format('d M Y'),
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'currency' => $order->currency,
            'customer' => [
                'name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone,
            ],
            'shipping_address' => $order->shippingAddress ? [
                'full_name' => $order->shippingAddress->first_name . ' ' . $order->shippingAddress->last_name,
                'address' => $order->shippingAddress->address_line1,
                'address2' => $order->shippingAddress->address_line2,
                'city' => $order->shippingAddress->city,
                'state' => $order->shippingAddress->state,
                'postal_code' => $order->shippingAddress->postal_code,
                'country' => $order->shippingAddress->country,
                'phone' => $order->shippingAddress->phone,
            ] : null,
            'billing_address' => $order->billingAddress ? [
                'full_name' => $order->billingAddress->first_name . ' ' . $order->billingAddress->last_name,
                'address' => $order->billingAddress->address_line1,
                'address2' => $order->billingAddress->address_line2,
                'city' => $order->billingAddress->city,
                'state' => $order->billingAddress->state,
                'postal_code' => $order->billingAddress->postal_code,
                'country' => $order->billingAddress->country,
            ] : null,
            'items' => $order->items->map(function ($item) {
                return [
                    'name' => $item->product_name,
                    'sku' => $item->sku,
                    'variant' => $item->variant,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity,
                    'formatted_price' => formatPrice($item->price),
                    'formatted_total' => formatPrice($item->price * $item->quantity),
                ];
            })->toArray(),
            'subtotal' => $order->subtotal,
            'discount' => $order->discount_amount,
            'shipping' => $order->shipping_amount,
            'tax' => $order->tax_amount,
            'total' => $order->total,
            'formatted_subtotal' => formatPrice($order->subtotal),
            'formatted_discount' => formatPrice($order->discount_amount),
            'formatted_shipping' => formatPrice($order->shipping_amount),
            'formatted_tax' => formatPrice($order->tax_amount),
            'formatted_total' => formatPrice($order->total),
            'store' => [
                'name' => config('app.name'),
                'email' => config('mail.from.address'),
                'phone' => config('settings.store_phone', ''),
                'address' => config('settings.store_address', ''),
            ],
        ];
    }

    public function generatePdf(Order $order): \Barryvdh\DomPDF\PDF
    {
        $data = $this->formatInvoiceData($order);
        return PDF::loadView('invoices.template', $data);
    }
}
