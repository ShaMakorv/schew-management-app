@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500 text-sm mt-1">Welcome back, here's your store overview today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Sales -->
    <div class="stat-card stagger-1" style="animation: fadeInUp 0.4s ease-out 50ms forwards; opacity: 0;">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-gradient-to-br from-green-50 to-green-100 rounded-xl">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-green-500 text-sm font-bold bg-green-50 px-2 py-1 rounded-full">+12%</span>
        </div>
        <p class="text-sm text-gray-500 font-medium">Today's Sales</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
    </div>

    <!-- Today's Orders -->
    <div class="stat-card stagger-2" style="animation: fadeInUp 0.4s ease-out 100ms forwards; opacity: 0;">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>
        <p class="text-sm text-gray-500 font-medium">Today's Orders</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $todayOrders }}</h3>
    </div>

    <!-- Total Products -->
    <div class="stat-card stagger-3" style="animation: fadeInUp 0.4s ease-out 150ms forwards; opacity: 0;">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>
        <p class="text-sm text-gray-500 font-medium">Total Products</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</h3>
    </div>

    <!-- Low Stock -->
    <div class="stat-card stagger-4" style="animation: fadeInUp 0.4s ease-out 200ms forwards; opacity: 0;">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-gradient-to-br from-red-50 to-red-100 rounded-xl">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <span class="animate-pulse-soft bg-red-100 text-red-600 text-[10px] px-2 py-1 rounded-full uppercase font-bold">Alert</span>
        </div>
        <p class="text-sm text-gray-500 font-medium">Low Stock Alert</p>
        <h3 class="text-2xl font-bold text-red-600 mt-1">{{ $lowStockProducts }} <span class="text-sm font-normal text-gray-400 italic">items</span></h3>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Recent Orders -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 250ms forwards; opacity: 0;">
        <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700">Recent Orders</h3>
            <a href="{{ route('orders.index') }}" class="text-blue-600 text-sm font-semibold hover:text-blue-800 transition-colors">View All</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentOrders as $order)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-blue-50/30 transition-colors duration-150">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-sm hover:scale-110 transition-transform duration-200">
                        {{ substr($order->order_number, -4) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-400">{{ $order->customer_name }} - {{ $order->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full transition-all duration-200 hover:scale-105
                        @if($order->status === 'completed') bg-green-100 text-green-700
                        @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                    <p class="text-sm font-semibold text-gray-800 mt-1">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <p>No orders yet</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 300ms forwards; opacity: 0;">
        <div class="px-6 py-4 border-b border-gray-50">
            <h3 class="font-bold text-gray-700">Top Products</h3>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($topProducts as $index => $product)
            <div class="px-6 py-4 hover:bg-purple-50/30 transition-colors duration-150">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center text-purple-600 font-bold text-xs">
                            #{{ $index + 1 }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">Stock: {{ $product->stock }} {{ $product->unit }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-gray-700 bg-gray-50 px-2 py-1 rounded-lg">{{ $product->total_sold ?? 0 }} sold</span>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-400">
                <p>No sales data yet</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Bottom Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Quick Stats -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" style="animation: fadeInUp 0.4s ease-out 350ms forwards; opacity: 0;">
        <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            Quick Stats
        </h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors duration-200">
                <span class="text-sm text-gray-600">Pending Orders</span>
                <span class="text-sm font-bold text-yellow-600 bg-yellow-200 px-2 py-1 rounded-full">{{ $pendingOrders }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                <span class="text-sm text-gray-600">Completed Today</span>
                <span class="text-sm font-bold text-green-600 bg-green-200 px-2 py-1 rounded-full">{{ $completedOrdersToday }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                <span class="text-sm text-gray-600">Monthly Revenue</span>
                <span class="text-sm font-bold text-blue-600 bg-blue-200 px-2 py-1 rounded-full">Rp {{ number_format($monthlySales->sum('total'), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Sales Trend -->
    <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6" style="animation: fadeInUp 0.4s ease-out 400ms forwards; opacity: 0;">
        <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            Sales Trend (30 Days)
        </h3>
        <div class="flex items-end gap-1 h-40">
            @php
                $maxSale = $monthlySales->max('total') ?: 1;
            @endphp
            @forelse($monthlySales as $sale)
            <div class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded-t hover:from-blue-600 hover:to-blue-500 transition-all duration-200 cursor-pointer hover:scale-105 relative group" style="height: {{ ($sale->total / $maxSale) * 100 }}%" title="Rp {{ number_format($sale->total, 0, ',', '.') }} - {{ $sale->date }}">
                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none">
                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                </div>
            </div>
            @empty
            <div class="w-full text-center text-gray-400 flex items-center justify-center">No sales data</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
