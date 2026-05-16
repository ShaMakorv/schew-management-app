@extends('layouts.app')

@section('title', 'Sales')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Sales</h1>
        <p class="text-gray-500 text-sm mt-1">Track sales and transactions</p>
    </div>
    <a href="{{ route('sales.create') }}" class="mt-4 sm:mt-0 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-all duration-300 flex items-center gap-2 shadow-lg shadow-green-500/25 hover:shadow-xl hover:shadow-green-500/30 hover:-translate-y-0.5 active:translate-y-0 btn-press">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Sale
    </a>
</div>

<!-- Revenue Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover-lift hover-glow" style="animation: fadeInUp 0.4s ease-out 50ms forwards; opacity: 0;">
        <p class="text-sm text-gray-500 font-medium">Today's Revenue</p>
        <h3 class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover-lift hover-glow" style="animation: fadeInUp 0.4s ease-out 100ms forwards; opacity: 0;">
        <p class="text-sm text-gray-500 font-medium">Transactions Today</p>
        <h3 class="text-2xl font-bold text-blue-600 mt-1">{{ $totalTransactions }}</h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover-lift hover-glow" style="animation: fadeInUp 0.4s ease-out 150ms forwards; opacity: 0;">
        <p class="text-sm text-gray-500 font-medium">Avg. Transaction</p>
        <h3 class="text-2xl font-bold text-purple-600 mt-1">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover-lift hover-glow" style="animation: fadeInUp 0.4s ease-out 200ms forwards; opacity: 0;">
        <p class="text-sm text-gray-500 font-medium">Monthly Revenue</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalRevenueMonth, 0, ',', '.') }}</h3>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 250ms forwards; opacity: 0;">
    <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search sale number..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-all duration-200 active:scale-95">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">Sale No.</th>
                    <th class="px-6 py-4">Order No.</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Payment</th>
                    <th class="px-6 py-4">Cashier</th>
                    <th class="px-6 py-4">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sales as $index => $sale)
                <tr class="table-row-hover" style="animation: fadeInUp 0.3s ease-out {{ 150 + ($index * 30) }}ms forwards; opacity: 0;">
                    <td class="px-6 py-4 font-mono font-medium text-green-600">{{ $sale->sale_number }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $sale->order->order_number ?? '-' }}</td>
                    <td class="px-6 py-4 font-semibold text-gray-800">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="badge bg-blue-100 text-blue-700 hover:bg-blue-200 capitalize">{{ $sale->payment_method }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $sale->user->name }}</td>
                    <td class="px-6 py-4 text-gray-500 text-sm">{{ $sale->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-gray-400">No sales found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sales->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $sales->links() }}
    </div>
    @endif
</div>

@if($paymentMethods->isNotEmpty())
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6" style="animation: fadeInUp 0.4s ease-out 300ms forwards; opacity: 0;">
    <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
        Payment Methods (Today)
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($paymentMethods as $index => $method)
        <div class="p-4 bg-gradient-to-br from-gray-50 to-white rounded-lg hover:shadow-md transition-all duration-300 hover:-translate-y-1 border border-gray-100" style="animation: fadeInUp 0.3s ease-out {{ 350 + ($index * 50) }}ms forwards; opacity: 0;">
            <p class="text-sm font-medium text-gray-600 capitalize">{{ $method->payment_method }}</p>
            <p class="text-lg font-bold text-gray-800">{{ $method->count }}</p>
            <p class="text-sm text-gray-500">Rp {{ number_format($method->total, 0, ',', '.') }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
