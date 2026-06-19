<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment as PayPalPayment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Api\Refund;
use PayPal\Api\RefundRequest;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    protected ApiContext $apiContext;

    public function __construct()
    {
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                config('services.paypal.client_id'),
                config('services.paypal.secret')
            )
        );
        $this->apiContext->setConfig([
            'mode' => config('services.paypal.mode', 'sandbox'),
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path('logs/paypal.log'),
            'log.LogLevel' => 'ERROR',
        ]);
    }

    public function charge(Order $order, array $paymentData): array
    {
        try {
            $payer = new Payer();
            $payer->setPaymentMethod('paypal');

            $amount = new Amount();
            $amount->setTotal(number_format($order->total, 2, '.', ''))
                   ->setCurrency($order->currency ?? 'USD');

            $transaction = new Transaction();
            $transaction->setAmount($amount)
                       ->setDescription("Order #{$order->order_number}")
                       ->setInvoiceNumber($order->order_number);

            $redirectUrls = new RedirectUrls();
            $redirectUrls->setReturnUrl($paymentData['return_url'] ?? url('api/payments/paypal/success'))
                        ->setCancelUrl($paymentData['cancel_url'] ?? url('api/payments/paypal/cancel'));

            $payment = new PayPalPayment();
            $payment->setIntent('sale')
                   ->setPayer($payer)
                   ->setTransactions([$transaction])
                   ->setRedirectUrls($redirectUrls);

            $payment->create($this->apiContext);

            return [
                'success' => true,
                'transaction_id' => $payment->getId(),
                'status' => 'pending',
                'approval_url' => $payment->getApprovalLink(),
                'payment_id' => $payment->getId(),
            ];
        } catch (\Exception $e) {
            Log::error('PayPal payment failed: ' . $e->getMessage());
            return [
                'success' => false,
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function executePayment(string $paymentId, string $payerId): array
    {
        try {
            $payment = PayPalPayment::get($paymentId, $this->apiContext);
            $execution = new \PayPal\Api\PaymentExecution();
            $execution->setPayerId($payerId);

            $result = $payment->execute($execution, $this->apiContext);

            return [
                'success' => $result->getState() === 'approved',
                'transaction_id' => $result->getId(),
                'status' => $result->getState() === 'approved' ? 'completed' : 'failed',
            ];
        } catch (\Exception $e) {
            Log::error('PayPal execution failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function refund(Payment $payment, float $amount, string $reason): array
    {
        try {
            $paypalPayment = PayPalPayment::get($payment->transaction_id, $this->apiContext);

            $transaction = $paypalPayment->getTransactions()[0];
            $relatedResources = $transaction->getRelatedResources();
            $sale = $relatedResources[0]->getSale();

            $refundRequest = new RefundRequest();
            $refundAmount = new Amount();
            $refundAmount->setTotal(number_format($amount, 2, '.', ''))
                        ->setCurrency($payment->currency ?? 'USD');
            $refundRequest->setAmount($refundAmount);

            $refund = $sale->refund($refundRequest, $this->apiContext);

            return [
                'success' => $refund->getState() === 'completed',
                'refund_id' => $refund->getId(),
                'amount' => $amount,
                'status' => $refund->getState(),
            ];
        } catch (\Exception $e) {
            Log::error('PayPal refund failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function handleWebhook(array $payload): void
    {
        $eventType = $payload['event_type'] ?? null;

        switch ($eventType) {
            case 'PAYMENT.SALE.COMPLETED':
                $this->handleSaleCompleted($payload);
                break;
            case 'PAYMENT.SALE.REFUNDED':
                $this->handleSaleRefunded($payload);
                break;
            default:
                Log::info('Unhandled PayPal webhook: ' . $eventType);
        }
    }

    protected function handleSaleCompleted(array $data): void
    {
        $resource = $data['resource'] ?? [];
        $invoiceNumber = $resource['invoice_number'] ?? null;
        if ($invoiceNumber) {
            $order = Order::where('order_number', $invoiceNumber)->first();
            if ($order) {
                $order->update(['payment_status' => 'paid']);
            }
        }
    }

    protected function handleSaleRefunded(array $data): void
    {
        $resource = $data['resource'] ?? [];
        $invoiceNumber = $resource['invoice_number'] ?? null;
        if ($invoiceNumber) {
            $order = Order::where('order_number', $invoiceNumber)->first();
            if ($order) {
                $order->update(['payment_status' => 'refunded']);
            }
        }
    }
}
