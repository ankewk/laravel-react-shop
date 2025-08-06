<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * 管理员仪表盘数据
     */
    public function index(Request $request)
    {
        $dateRange = $request->get('date_range', 30); // 默认30天
        $startDate = Carbon::now()->subDays($dateRange);

        // 基础统计
        $stats = [
            'total_users' => User::where('role', 'customer')->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'recent_orders' => Order::where('created_at', '>=', $startDate)->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'recent_revenue' => Order::where('created_at', '>=', $startDate)
                                   ->where('payment_status', 'paid')
                                   ->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        // 订单状态统计
        $orderStatusStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // 支付状态统计
        $paymentStatusStats = [
            'pending' => Order::where('payment_status', 'pending')->count(),
            'paid' => Order::where('payment_status', 'paid')->count(),
            'failed' => Order::where('payment_status', 'failed')->count(),
            'refunded' => Order::where('payment_status', 'refunded')->count(),
        ];

        // 每日销售数据（最近30天）
        $dailySales = Order::where('created_at', '>=', Carbon::now()->subDays(30))
            ->where('payment_status', 'paid')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 热销产品（最近30天）
        $topProducts = \DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', Carbon::now()->subDays(30))
            ->select(
                'products.id',
                'products.name',
                'products.price',
                \DB::raw('SUM(order_items.quantity) as total_sold'),
                \DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        // 最近注册用户
        $recentUsers = User::where('role', 'customer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'email', 'created_at']);

        // 最近订单
        $recentOrders = Order::with(['user:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['id', 'order_number', 'user_id', 'status', 'total_amount', 'created_at']);

        // 库存不足产品
        $lowStockProducts = Product::where('manage_stock', true)
            ->where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')
            ->limit(10)
            ->get(['id', 'name', 'sku', 'stock_quantity']);

        // 月度比较（当前月 vs 上个月）
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        $currentMonthStats = [
            'orders' => Order::where('created_at', '>=', $currentMonth)->count(),
            'revenue' => Order::where('created_at', '>=', $currentMonth)
                            ->where('payment_status', 'paid')
                            ->sum('total_amount'),
            'users' => User::where('role', 'customer')
                          ->where('created_at', '>=', $currentMonth)
                          ->count(),
        ];

        $lastMonthStats = [
            'orders' => Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count(),
            'revenue' => Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])
                            ->where('payment_status', 'paid')
                            ->sum('total_amount'),
            'users' => User::where('role', 'customer')
                          ->whereBetween('created_at', [$lastMonth, $lastMonthEnd])
                          ->count(),
        ];

        // 计算增长率
        $growth = [
            'orders' => $this->calculateGrowthRate($lastMonthStats['orders'], $currentMonthStats['orders']),
            'revenue' => $this->calculateGrowthRate($lastMonthStats['revenue'], $currentMonthStats['revenue']),
            'users' => $this->calculateGrowthRate($lastMonthStats['users'], $currentMonthStats['users']),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'overview' => $stats,
                'order_status' => $orderStatusStats,
                'payment_status' => $paymentStatusStats,
                'daily_sales' => $dailySales,
                'top_products' => $topProducts,
                'recent_users' => $recentUsers,
                'recent_orders' => $recentOrders,
                'low_stock_products' => $lowStockProducts,
                'monthly_comparison' => [
                    'current' => $currentMonthStats,
                    'last' => $lastMonthStats,
                    'growth' => $growth
                ]
            ]
        ]);
    }

    /**
     * 计算增长率
     */
    private function calculateGrowthRate($previous, $current)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * 获取指定时间范围的统计数据
     */
    public function getStats(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'metrics' => 'array|in:orders,revenue,users,products'
        ]);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->endOfDay();
        $metrics = $validated['metrics'] ?? ['orders', 'revenue'];

        $data = [];

        if (in_array('orders', $metrics)) {
            $data['orders'] = Order::whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        }

        if (in_array('revenue', $metrics)) {
            $data['revenue'] = Order::whereBetween('created_at', [$startDate, $endDate])
                ->where('payment_status', 'paid')
                ->selectRaw('DATE(created_at) as date, SUM(total_amount) as amount')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        }

        if (in_array('users', $metrics)) {
            $data['users'] = User::where('role', 'customer')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        }

        if (in_array('products', $metrics)) {
            $data['products'] = Product::whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
