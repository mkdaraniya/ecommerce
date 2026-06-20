<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order.user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('gateway_transaction_id', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['amount', 'payment_method', 'status', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $payments = $query->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['order.user', 'order.items'])->findOrFail($id);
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
