<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'method'])->latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['order.user', 'order.items', 'method'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function refund($id)
    {
        $payment = Payment::findOrFail($id);
        if ($payment->status !== 'completed') {
            return back()->with('error', 'Only completed payments can be refunded');
        }
        $payment->update(['status' => 'refunded', 'refunded_at' => now()]);
        $payment->order->update(['payment_status' => 'refunded', 'refunded_at' => now()]);
        return back()->with('success', 'Payment refunded successfully');
    }
}
