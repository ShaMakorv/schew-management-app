<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Sale::whereDate('created_at', today())->sum('total');
        $todayOrders = Order::whereDate('created_at', today())->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrdersToday = Order::where('status', 'completed')->whereDate('created_at', today())->count();

        $monthlySales = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $recentOrders = Order::with(['items.product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        $recentSales = Sale::with(['order', 'user'])
            ->latest()
            ->take(10)
            ->get();

        $topProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
            $query->select(DB::raw('SUM(quantity)'));
        }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSales',
            'todayOrders',
            'totalProducts',
            'lowStockProducts',
            'pendingOrders',
            'completedOrdersToday',
            'monthlySales',
            'recentOrders',
            'recentSales',
            'topProducts'
        ));
    }
}
