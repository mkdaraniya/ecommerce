<?php

namespace App\Services\Vendor;

use App\Models\Vendor;
use App\Models\VendorPayout;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class VendorPayoutService
{
    public function createPayout(Vendor $vendor, float $amount, ?string $notes = null): VendorPayout
    {
        $pendingAmount = $this->getPendingAmount($vendor);

        if ($amount > $pendingAmount) {
            throw new \RuntimeException('Requested amount exceeds available pending balance.');
        }

        $fee = $this->calculateFee($vendor, $amount);

        return VendorPayout::create([
            'vendor_id' => $vendor->id,
            'amount' => $amount,
            'fee' => $fee,
            'total' => $amount - $fee,
            'status' => 'pending',
            'notes' => $notes,
        ]);
    }

    public function processPayout(VendorPayout $payout, string $paymentMethod, string $reference = null): VendorPayout
    {
        if ($payout->status !== 'pending') {
            throw new \RuntimeException('Only pending payouts can be processed.');
        }

        $payout->update([
            'status' => 'completed',
            'payment_method' => $paymentMethod,
            'reference' => $reference,
            'paid_at' => now(),
        ]);

        $payout->vendor->user->notifications()->create([
            'type' => 'payout_completed',
            'title' => 'Payout Completed',
            'message' => 'Your payout of ' . formatPrice($payout->amount) . ' has been processed.',
            'data' => ['payout_id' => $payout->id, 'amount' => $payout->amount],
        ]);

        return $payout;
    }

    public function getPayoutHistory(Vendor $vendor, int $perPage = 20): LengthAwarePaginator
    {
        return VendorPayout::where('vendor_id', $vendor->id)
            ->latest()
            ->paginate($perPage);
    }

    public function getPendingAmount(Vendor $vendor): float
    {
        $totalRevenue = $vendor->orders()
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total');

        $totalCommission = $this->calculateTotalCommission($vendor, $totalRevenue);

        $totalPaid = $this->getTotalPaid($vendor);

        $netEarnings = $totalRevenue - $totalCommission;

        return round($netEarnings - $totalPaid, 2);
    }

    public function getTotalPaid(Vendor $vendor): float
    {
        return (float) VendorPayout::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->sum('amount');
    }

    protected function calculateFee(Vendor $vendor, float $amount): float
    {
        $feeRate = config('marketplace.payout_fee_rate', 0);
        return round(($amount * $feeRate) / 100, 2);
    }

    protected function calculateTotalCommission(Vendor $vendor, float $totalRevenue): float
    {
        if ($vendor->commission_type === 'fixed') {
            return $vendor->commission_rate;
        }

        return round(($totalRevenue * $vendor->commission_rate) / 100, 2);
    }

    public function cancelPayout(VendorPayout $payout, string $reason): VendorPayout
    {
        if ($payout->status === 'completed') {
            throw new \RuntimeException('Completed payouts cannot be cancelled.');
        }

        $payout->update([
            'status' => 'cancelled',
            'notes' => $reason . ($payout->notes ? ' | ' . $payout->notes : ''),
        ]);

        return $payout;
    }

    public function getPayoutSummary(Vendor $vendor): array
    {
        return [
            'pending_amount' => $this->getPendingAmount($vendor),
            'total_paid' => $this->getTotalPaid($vendor),
            'pending_payouts' => VendorPayout::where('vendor_id', $vendor->id)
                ->where('status', 'pending')
                ->sum('amount'),
            'total_payouts' => VendorPayout::where('vendor_id', $vendor->id)
                ->where('status', 'completed')
                ->count(),
        ];
    }
}
