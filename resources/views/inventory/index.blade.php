@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Inventory Management</h1>
    <p class="text-gray-500 text-sm mt-1">Track stock levels and adjustments</p>
</div>

<!-- Stock Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 100ms forwards; opacity: 0;">
    <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
                <option value="">All Products</option>
                <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
            </select>
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-all duration-200 active:scale-95">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">Product</th>
                    <th class="px-6 py-4">SKU</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Current Stock</th>
                    <th class="px-6 py-4">Min Stock</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $index => $product)
                <tr class="table-row-hover" style="animation: fadeInUp 0.3s ease-out {{ 150 + ($index * 30) }}ms forwards; opacity: 0;">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-100 to-red-100 rounded-lg flex items-center justify-center text-orange-600 font-bold text-sm">
                                {{ strtoupper(substr($product->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $product->sku }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="font-semibold {{ $product->isLowStock() ? 'text-red-600 bg-red-50 px-2 py-1 rounded-full' : 'text-gray-800' }}">
                            {{ $product->stock }} {{ $product->unit }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->min_stock }} {{ $product->unit }}</td>
                    <td class="px-6 py-4">
                        @if($product->stock == 0)
                            <span class="badge bg-red-100 text-red-700 hover:bg-red-200">Out of Stock</span>
                        @elseif($product->isLowStock())
                            <span class="badge bg-yellow-100 text-yellow-700 hover:bg-yellow-200">Low Stock</span>
                        @else
                            <span class="badge bg-green-100 text-green-700 hover:bg-green-200">In Stock</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('inventory.adjust', $product) }}" class="text-blue-600 hover:text-blue-800 transition-colors p-2 rounded-lg hover:bg-blue-50">Adjust Stock</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <p class="text-gray-400">No products found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $products->links() }}
    </div>
    @endif
</div>

<!-- Activity Log -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 200ms forwards; opacity: 0;">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-700 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Recent Inventory Activity
        </h3>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($logs as $index => $log)
        <div class="px-6 py-4 flex items-center justify-between table-row-hover" style="animation: fadeInUp 0.3s ease-out {{ 250 + ($index * 30) }}ms forwards; opacity: 0;">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-transform duration-200 hover:scale-110
                    @if($log->type === 'restock' || $log->type === 'return') bg-gradient-to-br from-green-100 to-green-200 text-green-600
                    @else bg-gradient-to-br from-red-100 to-red-200 text-red-600 @endif">
                    @if($log->type === 'restock' || $log->type === 'return') + @else - @endif{{ $log->quantity }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ $log->product->name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ ucfirst($log->type) }} by {{ $log->user->name ?? 'System' }} - {{ $log->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
            <div class="text-right text-sm">
                <p class="text-gray-500">{{ $log->stock_before }} -> <span class="font-semibold text-gray-800">{{ $log->stock_after }}</span></p>
                @if($log->notes)
                    <p class="text-xs text-gray-400">{{ $log->notes }}</p>
                @endif
            </div>
        </div>
        @empty
        <div class="px-6 py-12 text-center text-gray-400">
            <p>No activity yet</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
