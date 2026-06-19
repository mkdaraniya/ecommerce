<?php

namespace App\Services\Report;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function salesReport(string $startDate, string $endDate, string $groupBy = 'day'): array
    {
        $format = match ($groupBy) {
            'day' => 'Y-m-d',
            'week' => 'Y-W',
            'month' => 'Y-m',
            'year' => 'Y',
            default => 'Y-m-d',
        };

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['delivered', 'completed'])
            ->get()
            ->groupBy(function ($order) use ($format) {
                return $order->created_at->format($format);
            });

        $data = [];
        foreach ($orders as $period => $periodOrders) {
            $data[] = [
                'period' => $period,
                'orders_count' => $periodOrders->count(),
                'total_revenue' => round($periodOrders->sum('total'), 2),
                'subtotal' => round($periodOrders->sum('subtotal'), 2),
                'discount' => round($periodOrders->sum('discount_amount'), 2),
                'shipping' => round($periodOrders->sum('shipping_amount'), 2),
                'tax' => round($periodOrders->sum('tax_amount'), 2),
                'average_order_value' => $periodOrders->count() > 0
                    ? round($periodOrders->sum('total') / $periodOrders->count(), 2)
                    : 0,
            ];
        }

        $totalOrders = array_sum(array_column($data, 'orders_count'));
        $totalRevenue = array_sum(array_column($data, 'total_revenue'));

        return [
            'data' => $data,
            'summary' => [
                'total_orders' => $totalOrders,
                'total_revenue' => round($totalRevenue, 2),
                'average_order_value' => $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0,
            ],
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'group_by' => $groupBy,
            ],
        ];
    }

    public function topProducts(int $limit = 20): array
    {
        $products = OrderItem::select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total) as total_revenue'),
                DB::raw('COUNT(DISTINCT order_id) as order_count')
            )
            ->whereHas('order', function ($q) {
                $q->whereIn('status', ['delivered', 'completed']);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->take($limit)
            ->get();

        $products->load('product.images', 'product.brand');

        return $products->map(function ($item) {
            return [
                'product' => [
                    'id' => $item->product->id ?? null,
                    'name' => $item->product->name ?? 'Deleted Product',
                    'slug' => $item->product->slug ?? null,
                    'price' => $item->product->price ?? 0,
                    'image' => $item->product->images->first()->url ?? null,
                ],
                'total_quantity' => (int) $item->total_quantity,
                'total_revenue' => round((float) $item->total_revenue, 2),
                'order_count' => (int) $item->order_count,
            ];
        })->toArray();
    }

    public function topVendors(int $limit = 20): array
    {
        $vendors = Vendor::select(
                'vendors.*',
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('SUM(orders.total) as total_revenue'),
                DB::raw('AVG(orders.total) as avg_order_value')
            )
            ->join('products', 'vendors.id', '=', 'products.vendor_id')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['delivered', 'completed'])
            ->groupBy('vendors.id')
            ->orderByDesc('total_revenue')
            ->take($limit)
            ->get();

        return $vendors->map(function ($vendor) {
            return [
                'id' => $vendor->id,
                'store_name' => $vendor->store_name,
                'slug' => $vendor->slug,
                'logo' => $vendor->logo_url,
                'rating' => $vendor->rating,
                'total_orders' => (int) $vendor->total_orders,
                'total_revenue' => round((float) $vendor->total_revenue, 2),
                'avg_order_value' => round((float) ($vendor->avg_order_value ?? 0), 2),
                'commission_earned' => round((float) ($vendor->total_revenue * $vendor->commission_rate / 100), 2),
            ];
        })->toArray();
    }

    public function revenueByVendor(int $vendorId, string $startDate, string $endDate): array
    {
        $vendor = Vendor::findOrFail($vendorId);

        $orders = Order::whereHas('items', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['delivered', 'completed'])
            ->get();

        $totalRevenue = $orders->sum('total');
        $totalCommission = $orders->sum(function ($order) use ($vendor) {
            return ($order->total * $vendor->commission_rate) / 100;
        });

        return [
            'vendor' => [
                'id' => $vendor->id,
                'store_name' => $vendor->store_name,
                'commission_rate' => $vendor->commission_rate,
            ],
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'total_orders' => $orders->count(),
                'total_revenue' => round($totalRevenue, 2),
                'total_commission' => round($totalCommission, 2),
                'net_payout' => round($totalRevenue - $totalCommission, 2),
                'average_order_value' => $orders->count() > 0
                    ? round($totalRevenue / $orders->count(), 2)
                    : 0,
            ],
        ];
    }

    public function orderStatusReport(): array
    {
        $statuses = Order::select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('status')
            ->get();

        $total = $statuses->sum('count');

        return [
            'total_orders' => $total,
            'statuses' => $statuses->map(function ($status) use ($total) {
                return [
                    'status' => $status->status,
                    'count' => (int) $status->count,
                    'percentage' => $total > 0 ? round(($status->count / $total) * 100, 1) : 0,
                    'total_amount' => round((float) ($status->total ?? 0), 2),
                ];
            }),
            'payment_statuses' => Order::select('payment_status', DB::raw('COUNT(*) as count'))
                ->groupBy('payment_status')
                ->get()
                ->map(function ($status) {
                    return [
                        'status' => $status->payment_status,
                        'count' => (int) $status->count,
                    ];
                }),
        ];
    }

    public function customerReport(string $startDate, string $endDate): array
    {
        $newCustomers = User::whereBetween('created_at', [$startDate, $endDate])->count();

        $activeCustomers = User::whereHas('orders', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })->count();

        $topCustomers = User::select(
                'users.*',
                DB::raw('COUNT(orders.id) as order_count'),
                DB::raw('SUM(orders.total) as total_spent')
            )
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereIn('orders.status', ['delivered', 'completed'])
            ->groupBy('users.id')
            ->orderByDesc('total_spent')
            ->take(10)
            ->get();

        return [
            'period' => ['start_date' => $startDate, 'end_date' => $endDate],
            'summary' => [
                'new_customers' => $newCustomers,
                'active_customers' => $activeCustomers,
                'total_customers' => User::count(),
            ],
            'top_customers' => $topCustomers->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'order_count' => (int) $customer->order_count,
                    'total_spent' => round((float) $customer->total_spent, 2),
                ];
            }),
        ];
    }

    public function getDashboardStats(): array
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        return [
            'revenue' => [
                'today' => Order::whereDate('created_at', $today)->sum('total'),
                'this_month' => Order::where('created_at', '>=', $thisMonth)->sum('total'),
                'last_month' => Order::whereBetween('created_at', [$lastMonth, $thisMonth])->sum('total'),
            ],
            'orders' => [
                'today' => Order::whereDate('created_at', $today)->count(),
                'this_month' => Order::where('created_at', '>=', $thisMonth)->count(),
                'pending' => Order::where('status', 'pending')->count(),
                'processing' => Order::where('status', 'processing')->count(),
            ],
            'products' => [
                'total' => Product::count(),
                'active' => Product::where('status', 'published')->count(),
                'low_stock' => Product::where('is_stock_tracked', true)
                    ->whereColumn('stock_qty', '<=', 'low_stock_threshold')
                    ->count(),
                'out_of_stock' => Product::where('is_stock_tracked', true)
                    ->where('stock_qty', 0)
                    ->count(),
            ],
            'vendors' => [
                'total' => Vendor::count(),
                'active' => Vendor::where('status', 'active')->count(),
                'pending' => Vendor::where('status', 'pending')->count(),
            ],
            'customers' => [
                'total' => User::count(),
                'new_this_month' => User::where('created_at', '>=', $thisMonth)->count(),
            ],
        ];
    }
}
