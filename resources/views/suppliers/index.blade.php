@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Suppliers</h1>
        <p class="text-gray-500 text-sm mt-1">Manage your supplier contacts</p>
    </div>
    <a href="{{ route('suppliers.create') }}" class="mt-4 sm:mt-0 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 flex items-center gap-2 shadow-lg shadow-blue-500/25 hover:shadow-xl hover:shadow-blue-500/30 hover:-translate-y-0.5 active:translate-y-0 btn-press">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Supplier
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 100ms forwards; opacity: 0;">
    <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search suppliers..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-all duration-200 active:scale-95">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Contact Person</th>
                    <th class="px-6 py-4">Phone</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Products</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($suppliers as $index => $supplier)
                <tr class="table-row-hover" style="animation: fadeInUp 0.3s ease-out {{ 150 + ($index * 30) }}ms forwards; opacity: 0;">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-100 to-cyan-100 rounded-lg flex items-center justify-center text-teal-600 font-bold text-sm">
                                {{ strtoupper(substr($supplier->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $supplier->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $supplier->contact_person }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $supplier->phone }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $supplier->email ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-sm font-medium">{{ $supplier->products->count() }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge transition-all duration-200 hover:scale-105 {{ $supplier->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="text-blue-600 hover:text-blue-800 transition-colors p-2 rounded-lg hover:bg-blue-50">Edit</a>
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this supplier?')" class="text-red-600 hover:text-red-800 transition-colors p-2 rounded-lg hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                        <p class="text-gray-400">No suppliers found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suppliers->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $suppliers->links() }}
    </div>
    @endif
</div>
@endsection
