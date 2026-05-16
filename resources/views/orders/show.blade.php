@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Order {{ $order->order_number }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ $order->created_at->format('F d, Y H:i') }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700 mb-4">Order Items</h3>
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->product_name }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($order->notes)
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700 mb-2">Notes</h3>
            <p class="text-gray-600 text-sm">{{ $order->notes }}</p>
        </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Customer</h3>
            <div class="space-y-2 text-sm">
                <p class="text-gray-800 font-medium">{{ $order->customer_name }}</p>
                @if($order->customer_phone)
                    <p class="text-gray-500">{{ $order->customer_phone }}</p>
                @endif
                @if($order->customer_address)
                    <p class="text-gray-500">{{ $order->customer_address }}</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Payment Summary</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount > 0)
                <div class="flex justify-between">
                    <span class="text-gray-500">Discount</span>
                    <span class="text-red-600">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($order->tax > 0)
                <div class="flex justify-between">
                    <span class="text-gray-500">Tax</span>
                    <span>+ Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="pt-2 border-t border-gray-100">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Order Status</h3>
            <span class="px-3 py-2 text-sm font-semibold rounded-full inline-block
                @if($order->status === 'completed') bg-green-100 text-green-700
                @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst($order->status) }}
            </span>
            <p class="text-xs text-gray-400 mt-2">Created by: {{ $order->user->name }}</p>
        </div>
    </div>
</div>
@endsection
