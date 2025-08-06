<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product']);

        // 搜索功能
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 状态筛选
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // 支付状态筛选
        if ($request->has('payment_status') && $request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        // 日期范围筛选
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // 金额范围筛选
        if ($request->has('amount_min') && $request->amount_min) {
            $query->where('total_amount', '>=', $request->amount_min);
        }
        if ($request->has('amount_max') && $request->amount_max) {
            $query->where('total_amount', '<=', $request->amount_max);
        }

        // 排序
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $orders = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return response()->json([
            'success' => true,
            'data' => $order->load(['user', 'orderItems.product'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'shipping_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0'
        ]);

        // 自动设置发货和完成时间
        if ($validated['status'] === 'shipped' && !$order->shipped_at) {
            $validated['shipped_at'] = now();
        }
        if ($validated['status'] === 'delivered' && !$order->delivered_at) {
            $validated['delivered_at'] = now();
        }

        // 重新计算总金额（如果运费或税费有变化）
        if (isset($validated['shipping_amount']) || isset($validated['tax_amount'])) {
            $subtotal = $order->subtotal;
            $shippingAmount = $validated['shipping_amount'] ?? $order->shipping_amount;
            $taxAmount = $validated['tax_amount'] ?? $order->tax_amount;
            $validated['total_amount'] = $subtotal + $shippingAmount + $taxAmount;
        }

        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => '订单更新成功',
            'data' => $order->load(['user', 'orderItems.product'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // 只能删除pending状态的订单
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => '只能删除待处理状态的订单'
            ], 422);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => '订单删除成功'
        ]);
    }

    /**
     * 批量操作
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:update_status,update_payment_status,delete',
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'status' => 'required_if:action,update_status|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required_if:action,update_payment_status|in:pending,paid,failed,refunded'
        ]);

        $orders = Order::whereIn('id', $validated['order_ids']);

        switch ($validated['action']) {
            case 'update_status':
                $updateData = ['status' => $validated['status']];
                
                // 自动设置时间戳
                if ($validated['status'] === 'shipped') {
                    $updateData['shipped_at'] = now();
                } elseif ($validated['status'] === 'delivered') {
                    $updateData['delivered_at'] = now();
                }
                
                $orders->update($updateData);
                $message = '订单状态已更新';
                break;
                
            case 'update_payment_status':
                $orders->update(['payment_status' => $validated['payment_status']]);
                $message = '支付状态已更新';
                break;
                
            case 'delete':
                // 只能删除pending状态的订单
                $nonPendingCount = $orders->where('status', '!=', 'pending')->count();
                if ($nonPendingCount > 0) {
                    return response()->json([
                        'success' => false,
                        'message' => '只能删除待处理状态的订单'
                    ], 422);
                }
                $orders->delete();
                $message = '订单已删除';
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * 获取订单统计数据
     */
    public function statistics(Request $request)
    {
        $dateRange = $request->get('date_range', 30); // 默认30天
        $startDate = Carbon::now()->subDays($dateRange);

        $stats = [
            'total_orders' => Order::where('created_at', '>=', $startDate)->count(),
            'total_revenue' => Order::where('created_at', '>=', $startDate)
                                  ->where('payment_status', 'paid')
                                  ->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'shipped_orders' => Order::where('status', 'shipped')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'paid_orders' => Order::where('payment_status', 'paid')->count(),
            'unpaid_orders' => Order::where('payment_status', 'pending')->count(),
        ];

        // 每日订单统计
        $dailyOrders = Order::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 热销产品
        $topProducts = \DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->select('products.name', \DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'overview' => $stats,
                'daily_orders' => $dailyOrders,
                'top_products' => $topProducts
            ]
        ]);
    }

    /**
     * 导出订单数据
     */
    public function export(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product']);

        // 应用筛选条件
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->get();

        $exportData = $orders->map(function ($order) {
            return [
                '订单号' => $order->order_number,
                '客户姓名' => $order->user->name,
                '客户邮箱' => $order->user->email,
                '订单状态' => $order->status,
                '支付状态' => $order->payment_status,
                '订单金额' => $order->total_amount,
                '创建时间' => $order->created_at->format('Y-m-d H:i:s'),
                '商品数量' => $order->orderItems->count(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $exportData,
            'filename' => 'orders_' . date('Y-m-d_H-i-s') . '.csv'
        ]);
    }
}
