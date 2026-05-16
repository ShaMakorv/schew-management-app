@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Employees</h1>
        <p class="text-gray-500 text-sm mt-1">Manage your team members</p>
    </div>
    <a href="{{ route('employees.create') }}" class="mt-4 sm:mt-0 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 flex items-center gap-2 shadow-lg shadow-blue-500/25 hover:shadow-xl hover:shadow-blue-500/30 hover:-translate-y-0.5 active:translate-y-0 btn-press">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Employee
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="animation: fadeInUp 0.4s ease-out 100ms forwards; opacity: 0;">
    <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employees..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
            <select name="department" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
                <option value="">All Departments</option>
                <option value="sales" {{ request('department') === 'sales' ? 'selected' : '' }}>Sales</option>
                <option value="warehouse" {{ request('department') === 'warehouse' ? 'selected' : '' }}>Warehouse</option>
                <option value="admin" {{ request('department') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-200">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="on_leave" {{ request('status') === 'on_leave' ? 'selected' : '' }}>On Leave</option>
            </select>
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-all duration-200 active:scale-95">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">Employee ID</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Position</th>
                    <th class="px-6 py-4">Department</th>
                    <th class="px-6 py-4">Phone</th>
                    <th class="px-6 py-4">Hire Date</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $index => $employee)
                <tr class="table-row-hover" style="animation: fadeInUp 0.3s ease-out {{ 150 + ($index * 30) }}ms forwards; opacity: 0;">
                    <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $employee->employee_id }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $employee->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $employee->position }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $employee->department ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $employee->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-500 text-sm">{{ $employee->hire_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="badge transition-all duration-200 hover:scale-105
                            @if($employee->status === 'active') bg-green-100 text-green-700
                            @elseif($employee->status === 'on_leave') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('employees.edit', $employee) }}" class="text-blue-600 hover:text-blue-800 transition-colors p-2 rounded-lg hover:bg-blue-50">Edit</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this employee?')" class="text-red-600 hover:text-red-800 transition-colors p-2 rounded-lg hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <p class="text-gray-400">No employees found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $employees->links() }}
    </div>
    @endif
</div>
@endsection
