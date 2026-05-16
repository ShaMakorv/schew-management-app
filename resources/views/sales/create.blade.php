@extends('layouts.app')

@section('title', 'New Sale')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">New Sale</h1>
    <p class="text-gray-500 text-sm mt-1">Process a quick sale</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('sales.store') }}">
            @csrf
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Items</h3>
                <div id="saleItems">
                    <div class="sale-item flex gap-3 mb-3">
                        <select name="items[0][product_id]" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock }}">{{ $product->name }} - Rp {{ number_format($product->selling_price, 0, ',', '.') }} (Stock: {{ $product->stock }})</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[0][quantity]" placeholder="Qty" min="1" value="1" class="w-24 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
                    </div>
                </div>
                <button type="button" onclick="addItem()" class="text-green-600 hover:text-green-800 text-sm font-medium">+ Add Item</button>
            </div>

            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Payment</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                        <input type="number" name="discount" id="discountInput" value="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tax</label>
                        <input type="number" name="tax" id="taxInput" value="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                        <input type="number" name="amount_paid" id="amountPaid" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">Complete Sale</button>
                <a href="{{ route('sales.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">Cancel</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
        <h3 class="font-semibold text-gray-700 mb-4">Sale Summary</h3>
        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-medium" id="summarySubtotal">Rp 0</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Discount</span>
                <span class="font-medium text-red-600" id="summaryDiscount">- Rp 0</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Tax</span>
                <span class="font-medium" id="summaryTax">+ Rp 0</span>
            </div>
            <div class="pt-3 border-t border-gray-100">
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-700">Total</span>
                    <span class="font-bold text-xl text-green-600" id="summaryTotal">Rp 0</span>
                </div>
            </div>
            <div class="pt-3 border-t border-gray-100">
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-700">Change</span>
                    <span class="font-bold text-xl text-blue-600" id="summaryChange">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('saleItems');
    const div = document.createElement('div');
    div.className = 'sale-item flex gap-3 mb-3';
    div.innerHTML = `
        <select name="items[${itemCount}][product_id]" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
            <option value="">Select Product</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock }}">{{ $product->name }} - Rp {{ number_format($product->selling_price, 0, ',', '.') }} (Stock: {{ $product->stock }})</option>
            @endforeach
        </select>
        <input type="number" name="items[${itemCount}][quantity]" placeholder="Qty" min="1" value="1" class="w-24 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
    `;
    container.appendChild(div);
    itemCount++;
}
</script>
@endpush
@endsection
