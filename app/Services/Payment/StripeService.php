<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Refund;
use Stripe\Charge;
use Illuminate\Support\Facades\Log;

class StripeService
{
    protected string $secretKey;
    protected string $publicKey;

    public function __construct()
    {
        $this->secretKey = config('services.stripe.secret');
        $this->publicKey = config('services.stripe.key');
        Stripe::setApiKey($this->secretKey);
    }

    public function charge(Order $order, array $paymentData): array
    {
        try {
            $amount = (int) round($order->total * 100);

            $paymentIntent = PaymentIntent::create([
                'amount' => $amount,
                'currency' => strtolower($order->currency ?? 'usd'),
                'payment_method' => $paymentData['payment_method_id'] ?? null,
                'description' => "Order #{$order->order_number}",
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
                'confirm' => true,
                'return_url' => $paymentData['return_url'] ?? null,
            ]);

            return [
                'success' => $paymentIntent->status === 'succeeded',
                'transaction_id' => $paymentIntent->id,
                'amount' => $order->total,
                'status' => $paymentIntent->status === 'succeeded' ? 'completed' : 'pending',
                'client_secret' => $paymentIntent->client_secret,
                'requires_action' => $paymentIntent->status === 'requires_action',
                'next_action' => $paymentIntent->next_action ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('Stripe payment failed: ' . $e->getMessage());
            return [
                'success' => false,
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        try {
            $refund = Refund::create([
                'payment_intent' => $payment->transaction_id,
                'amount' => (int) round($amount * 100),
                'reason' => 'requested_by_customer',
                'metadata' => [
                    'reason' => $reason,
                ],
            ]);

            return [
                'success' => $refund->status === 'succeeded',
                'refund_id' => $refund->id,
                'amount' => $amount,
                'status' => $refund->status,
            ];
        } catch (\Exception $e) {
            Log::error('Stripe refund failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function handleWebhook(array $payload): void
    {
        $eventType = $payload['type'] ?? null;
        $eventData = $payload['data']['object'] ?? [];

        switch ($eventType) {
            case 'payment_intent.succeeded':
                $this->handlePaymentSuccess($eventData);
                break;
            case 'payment_intent.payment_failed':
                $this->handlePaymentFailure($eventData);
                break;
            case 'charge.refunded':
                $this->handleRefund($eventData);
                break;
            default:
                Log::info('Unhandled Stripe webhook event: ' . $eventType);
        }
    }

    protected function handlePaymentSuccess(array $data): void
    {
        $orderId = $data['metadata']['order_id'] ?? null;
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'paid_amount' => $data['amount'] / 100,
                ]);
            }
        }
    }

    protected function handlePaymentFailure(array $data): void
    {
        $orderId = $data['metadata']['order_id'] ?? null;
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order) {
                $order->update(['payment_status' => 'failed']);
            }
        }
    }

    protected function handleRefund(array $data): void
    {
        $paymentIntentId = $data['payment_intent'] ?? null;
        if ($paymentIntentId) {
            $payment = Payment::where('transaction_id', $paymentIntentId)->first();
            if ($payment) {
                $payment->update(['status' => 'refunded']);
                $payment->order->update(['payment_status' => 'refunded']);
            }
        }
    }
}
