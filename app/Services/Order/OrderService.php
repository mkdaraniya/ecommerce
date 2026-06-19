<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Services\Product\InventoryService;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderService
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected NotificationService $notificationService,
        protected InvoiceService $invoiceService
    ) {}

    public function createOrder(array $data): Order
    {
        $data['order_number'] = $data['order_number'] ?? generateOrderNumber();
        return Order::create($data);
    }

    public function updateStatus(Order $order, string $status, ?string $reason = null): Order
    {
        DB::transaction(function () use ($order, $status, $reason) {
            $oldStatus = $order->status;
            $order->update(['status' => $status]);

            OrderStatus::create([
                'order_id' => $order->id,
                'status' => $status,
                'reason' => $reason,
                'notified' => false,
                'actor_type' => auth()->user()?->isAdmin() ? 'admin' : (auth()->user()?->isVendor() ? 'vendor' : 'system'),
            ]);

            $timestamps = [
                'confirmed' => 'confirmed_at',
                'processing' => 'processing_at',
                'shipped' => 'shipped_at',
                'delivered' => 'delivered_at',
                'cancelled' => 'cancelled_at',
                'completed' => 'completed_at',
            ];

            if (isset($timestamps[$status])) {
                $order->update([$timestamps[$status] => now()]);
            }

            if ($status === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $this->inventoryService->releaseStock($product, $item->quantity);
                    }
                }
            }

            if ($status === 'delivered' || $status === 'completed') {
                foreach ($order->items as $item) {
                    if ($item->vendor_id) {
                        $vendor = \App\Models\Vendor::find($item->vendor_id);
                        if ($vendor) {
                            $vendorService = app(\App\Services\Vendor\VendorService::class);
                            $vendorService->updateVendorStats($vendor);
                        }
                    }
                }
            }

            $this->notificationService->send(
                $order->user,
                'order_status',
                'Order Status Updated',
                "Your order #{$order->order_number} status has been updated to {$status}." . ($reason ? " Reason: {$reason}" : ''),
                ['order_id' => $order->id, 'status' => $status]
            );
        });

        return $order->fresh();
    }

    public function cancelOrder(Order $order, string $reason): Order
    {
        if (in_array($order->status, ['delivered', 'completed', 'cancelled'])) {
            throw new \RuntimeException('Order cannot be cancelled in its current state.');
        }

        return $this->updateStatus($order, 'cancelled', $reason);
    }

    public function processReturn(Order $order, array $items, string $reason): Order
    {
        DB::transaction(function () use ($order, $items, $reason) {
            foreach ($items as $itemId) {
                $orderItem = OrderItem::findOrFail($itemId);
                $orderItem->update(['status' => 'returned']);

                $product = Product::find($orderItem->product_id);
                if ($product) {
                    $this->inventoryService->releaseStock($product, $orderItem->quantity);
                }
            }

            OrderStatus::create([
                'order_id' => $order->id,
                'status' => 'return_requested',
                'reason' => $reason,
                'notified' => false,
            ]);

            $order->update(['status' => 'return_requested']);
        });

        return $order->fresh();
    }

    public function getOrderTimeline(Order $order): \Illuminate\Database\Eloquent\Collection
    {
        return $order->statuses()->latest()->get();
    }

    public function getVendorOrders($vendor, array $filters = []): LengthAwarePaginator
    {
        $vendorId = $vendor instanceof \App\Models\Vendor ? $vendor->id : $vendor;

        $query = Order::whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->with('items', 'user', 'shippingAddress');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $perPage = $filters['per_page'] ?? 20;
        return $query->latest()->paginate($perPage);
    }

    public function getUserOrders($user, array $filters = []): LengthAwarePaginator
    {
        $query = Order::where('user_id', $user->id)->with('items', 'statuses');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $perPage = $filters['per_page'] ?? 20;
        return $query->latest()->paginate($perPage);
    }

    public function getOrderByNumber(string $orderNumber): ?Order
    {
        return Order::where('order_number', $orderNumber)
            ->with('items.product', 'shippingAddress', 'billingAddress', 'payments', 'statuses')
            ->first();
    }

    public function getOrderStats($user = null): array
    {
        $query = Order::query();
        if ($user) {
            $query->where('user_id', $user->id);
        }

        return [
            'total_orders' => (clone $query)->count(),
            'pending_orders' => (clone $query)->where('status', 'pending')->count(),
            'processing_orders' => (clone $query)->where('status', 'processing')->count(),
            'shipped_orders' => (clone $query)->where('status', 'shipped')->count(),
            'delivered_orders' => (clone $query)->where('status', 'delivered')->count(),
            'cancelled_orders' => (clone $query)->where('status', 'cancelled')->count(),
            'total_spent' => (clone $query)->whereIn('status', ['delivered', 'completed'])->sum('total'),
        ];
    }
}
