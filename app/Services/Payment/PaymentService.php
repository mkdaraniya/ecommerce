<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected array $gateways = [];

    public function __construct()
    {
        $this->gateways = [
            'stripe' => app(StripeService::class),
            'paypal' => app(PayPalService::class),
        ];
    }

    public function processPayment(Order $order, string $paymentMethod, array $paymentData): array
    {
        $gateway = $this->getPaymentGateway($paymentMethod);

        if (!$gateway) {
            throw new \RuntimeException("Payment gateway '{$paymentMethod}' is not supported.");
        }

        $result = $gateway->charge($order, $paymentData);

        Payment::create([
            'order_id' => $order->id,
            'transaction_id' => $result['transaction_id'] ?? null,
            'payment_method' => $paymentMethod,
            'amount' => $result['amount'] ?? $order->total,
            'currency' => $order->currency ?? config('app.currency'),
            'status' => $result['status'] ?? 'pending',
            'gateway_response' => json_encode($result),
            'paid_at' => ($result['status'] ?? null) === 'completed' ? now() : null,
        ]);

        if (($result['status'] ?? null) === 'completed') {
            $order->update([
                'payment_status' => 'paid',
                'paid_amount' => $result['amount'] ?? $order->total,
            ]);
        }

        return $result;
    }

    public function processRefund(Payment $payment, float $amount, string $reason): Payment
    {
        if ($payment->status !== 'completed') {
            throw new \RuntimeException('Only completed payments can be refunded.');
        }

        $gateway = $this->getPaymentGateway($payment->payment_method);

        if (!$gateway) {
            throw new \RuntimeException("Payment gateway '{$payment->payment_method}' is not supported.");
        }

        $result = $gateway->refund($payment, $amount, $reason);

        $payment->update([
            'status' => 'refunded',
            'gateway_response' => json_encode(array_merge(
                json_decode($payment->gateway_response ?? '{}', true) ?? [],
                ['refund' => $result]
            )),
        ]);

        $payment->order->update([
            'payment_status' => 'refunded',
        ]);

        return $payment;
    }

    public function handleWebhook(string $gateway, array $payload): void
    {
        $gatewayService = $this->getPaymentGateway($gateway);

        if (!$gatewayService) {
            Log::warning("Webhook received for unsupported gateway: {$gateway}");
            return;
        }

        $gatewayService->handleWebhook($payload);
    }

    public function getPaymentGateway(string $gateway)
    {
        return $this->gateways[$gateway] ?? null;
    }

    public function createPaymentIntent(Order $order, string $paymentMethod): array
    {
        $gateway = $this->getPaymentGateway($paymentMethod);

        if (!$gateway) {
            throw new \RuntimeException("Payment gateway '{$paymentMethod}' is not supported.");
        }

        return $gateway->createPaymentIntent($order);
    }

    public function getSupportedGateways(): array
    {
        return array_keys($this->gateways);
    }
}
