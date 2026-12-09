<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Báo cáo Thống kê Doanh thu & Tổng quan hệ thống (Sử dụng 100% Eloquent ORM)
     * Thống kê theo: Loại sản phẩm (Category), Sản phẩm (Product), và Khách hàng (User)
     */
    public function index()
    {
        // 1. CÁC CHỈ SỐ TỔNG QUAN (KPIs)
        $completedRevenue = Order::where('status', 'completed')->sum('total_price');
        $allActiveRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        
        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status', 'pending')->count();
        $processingOrders= Order::where('status', 'processing')->count();
        $shippingOrders  = Order::where('status', 'shipping')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalCustomers  = User::where(function ($q) {
            $q->where('role', 0)->orWhere('role', 'customer');
        })->count();

        // 2. TIÊU CHÍ 1: THỐNG KÊ DOANH THU THEO LOẠI SẢN PHẨM (DANH MỤC HOA)
        $categoryStats = Category::with(['products.orderDetails' => function ($q) {
            $q->whereHas('order', function ($o) {
                $o->where('status', '!=', 'cancelled');
            });
        }])->get()->map(function ($cat) {
            $soldCount = 0;
            $revenue = 0;
            foreach ($cat->products as $product) {
                foreach ($product->orderDetails as $detail) {
                    $soldCount += $detail->quantity;
                    $revenue   += ($detail->price * $detail->quantity);
                }
            }
            return [
                'name'          => $cat->name,
                'slug'          => $cat->slug,
                'product_count' => $cat->products->count(),
                'sold_count'    => $soldCount,
                'revenue'       => $revenue,
            ];
        })->sortByDesc('revenue')->values();

        // 3. TIÊU CHÍ 2: THỐNG KÊ THEO SẢN PHẨM HOA (TOP BÁN CHẠY NHẤT & DOANH THU CAO NHẤT)
        $topProducts = Product::with(['category', 'orderDetails' => function ($q) {
            $q->whereHas('order', function ($o) {
                $o->where('status', '!=', 'cancelled');
            });
        }])->get()->map(function ($product) {
            $quantitySold = $product->orderDetails->sum('quantity');
            $totalRev     = $product->orderDetails->sum(function ($d) {
                return $d->price * $d->quantity;
            });
            return [
                'product'       => $product,
                'quantity_sold' => $quantitySold,
                'total_revenue' => $totalRev,
            ];
        })->sortByDesc('quantity_sold')->take(5)->values();

        // 4. TIÊU CHÍ 3: THỐNG KÊ DOANH THU THEO KHÁCH HÀNG (TOP KHÁCH HÀNG MUA NHIỀU NHẤT)
        $topCustomers = User::with(['orders' => function ($q) {
            $q->where('status', '!=', 'cancelled');
        }])->get()->map(function ($user) {
            $orderCount = $user->orders->count();
            $totalSpent = $user->orders->sum('total_price');
            return [
                'user'        => $user,
                'order_count' => $orderCount,
                'total_spent' => $totalSpent,
            ];
        })->filter(function ($c) {
            return $c['order_count'] > 0;
        })->sortByDesc('total_spent')->take(5)->values();

        // 5. DANH SÁCH ĐƠN HÀNG MỚI NHẤT CẦN DUYỆT
        $recentOrders = Order::with(['user', 'details.product'])
            ->latest('id')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'completedRevenue',
            'allActiveRevenue',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'shippingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalProducts',
            'totalCategories',
            'totalCustomers',
            'categoryStats',
            'topProducts',
            'topCustomers',
            'recentOrders'
        ));
    }

    /**
     * Trang riêng: Thống kê Doanh thu bằng Biểu đồ (có chọn ngày tháng, 100% Eloquent ORM)
     */
    public function revenue(Request $request)
    {
        $fromDateInput = $request->query('from_date');
        $toDateInput   = $request->query('to_date');
        $fromDate      = null;
        $toDate        = null;

        try {
            if (!empty($fromDateInput)) {
                $fromDate      = Carbon::parse($fromDateInput)->startOfDay();
                $fromDateInput = $fromDate->toDateString();
            }
        } catch (\Throwable $e) {
            $fromDateInput = null;
        }

        try {
            if (!empty($toDateInput)) {
                $toDate      = Carbon::parse($toDateInput)->endOfDay();
                $toDateInput = $toDate->toDateString();
            }
        } catch (\Throwable $e) {
            $toDateInput = null;
        }

        if ($fromDate && $toDate && $fromDate->gt($toDate)) {
            [$fromDate, $toDate]           = [$toDate->copy()->startOfDay(), $fromDate->copy()->endOfDay()];
            [$fromDateInput, $toDateInput] = [$fromDate->toDateString(), $toDate->toDateString()];
        }

        $applyDateFilter = function ($query) use ($fromDate, $toDate) {
            if ($fromDate) {
                $query->where('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $query->where('created_at', '<=', $toDate);
            }
            return $query;
        };

        $completedRevenue = $applyDateFilter(Order::where('status', 'completed'))->sum('total_price');
        $allActiveRevenue = $applyDateFilter(Order::where('status', '!=', 'cancelled'))->sum('total_price');
        $totalOrders      = $applyDateFilter(Order::where('status', '!=', 'cancelled'))->count();

        // 1. Theo Ngày
        $dailyOrders = $applyDateFilter(
            Order::where('status', '!=', 'cancelled')->orderBy('created_at', 'asc')
        )->get();

        $dailyLabels   = [];
        $dailyRevenues = [];
        $dailyCounts   = [];

        foreach ($dailyOrders->groupBy(fn ($o) => $o->created_at ? $o->created_at->format('Y-m-d') : 'unknown') as $dateKey => $ordersInDay) {
            if ($dateKey === 'unknown') {
                continue;
            }
            $dailyLabels[]   = Carbon::parse($dateKey)->format('d/m/Y');
            $dailyRevenues[] = (float) $ordersInDay->sum('total_price');
            $dailyCounts[]   = $ordersInDay->count();
        }

        $dailyChartData = [
            'labels'   => $dailyLabels,
            'revenues' => $dailyRevenues,
            'counts'   => $dailyCounts,
        ];

        // 2. Theo Loại Sản Phẩm (Danh mục)
        $categoryStats = Category::with(['products.orderDetails' => function ($q) use ($applyDateFilter) {
            $q->whereHas('order', function ($o) use ($applyDateFilter) {
                $o->where('status', '!=', 'cancelled');
                $applyDateFilter($o);
            });
        }])->get()->map(function ($cat) {
            $revenue = 0;
            foreach ($cat->products as $product) {
                foreach ($product->orderDetails as $detail) {
                    $revenue += ($detail->price * $detail->quantity);
                }
            }
            return [
                'name'    => $cat->name,
                'revenue' => (float) $revenue,
            ];
        })->sortByDesc('revenue')->values();

        $categoryChartData = [
            'labels'   => $categoryStats->pluck('name')->values(),
            'revenues' => $categoryStats->pluck('revenue')->values(),
        ];

        // 3. Theo Sản Phẩm
        $topProducts = Product::with(['orderDetails' => function ($q) use ($applyDateFilter) {
            $q->whereHas('order', function ($o) use ($applyDateFilter) {
                $o->where('status', '!=', 'cancelled');
                $applyDateFilter($o);
            });
        }])->get()->map(function ($product) {
            $quantitySold = (int) $product->orderDetails->sum('quantity');
            $totalRev     = (float) $product->orderDetails->sum(fn ($d) => $d->price * $d->quantity);
            return [
                'name'          => $product->name,
                'quantity_sold' => $quantitySold,
                'total_revenue' => $totalRev,
            ];
        })->filter(fn ($i) => $i['quantity_sold'] > 0)
          ->sortByDesc('total_revenue')
          ->take(5)
          ->values();

        $productChartData = [
            'labels'   => $topProducts->pluck('name')->values(),
            'revenues' => $topProducts->pluck('total_revenue')->values(),
            'sold'     => $topProducts->pluck('quantity_sold')->values(),
        ];

        // 4. Theo Khách Hàng
        $topCustomers = User::with(['orders' => function ($q) use ($applyDateFilter) {
            $q->where('status', '!=', 'cancelled');
            $applyDateFilter($q);
        }])->get()->map(function ($user) {
            return [
                'name'        => $user->name,
                'order_count' => (int) $user->orders->count(),
                'total_spent' => (float) $user->orders->sum('total_price'),
            ];
        })->filter(fn ($c) => $c['order_count'] > 0)
          ->sortByDesc('total_spent')
          ->take(5)
          ->values();

        $customerChartData = [
            'labels' => $topCustomers->pluck('name')->values(),
            'spent'  => $topCustomers->pluck('total_spent')->values(),
            'orders' => $topCustomers->pluck('order_count')->values(),
        ];

        return view('admin.revenue', compact(
            'fromDateInput',
            'toDateInput',
            'completedRevenue',
            'allActiveRevenue',
            'totalOrders',
            'dailyChartData',
            'categoryChartData',
            'productChartData',
            'customerChartData'
        ));
    }
}
