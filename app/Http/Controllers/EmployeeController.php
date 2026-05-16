<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user')->latest();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('employee_id', 'like', '%' . $request->search . '%');
        }

        if ($request->department) {
            $query->where('department', $request->department);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $employees = $query->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'hire_date' => ['required', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'create_account' => ['nullable', 'accepted'],
            'account_email' => ['nullable', 'email', 'max:255'],
            'account_password' => ['nullable', 'min:8'],
            'account_role' => ['nullable', 'in:admin,manager,employee'],
        ]);

        $employee = Employee::create([
            'employee_id' => 'EMP-' . str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT),
            'name' => $validated['name'],
            'position' => $validated['position'],
            'department' => $validated['department'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'hire_date' => $validated['hire_date'],
            'salary' => $validated['salary'],
            'status' => 'active',
        ]);

        if ($request->filled('create_account') && $validated['account_email']) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['account_email'],
                'password' => Hash::make($validated['account_password'] ?? 'password'),
                'role' => $validated['account_role'] ?? 'employee',
            ]);

            $employee->update(['user_id' => $user->id]);
        }

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'hire_date' => ['required', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive,on_leave'],
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
