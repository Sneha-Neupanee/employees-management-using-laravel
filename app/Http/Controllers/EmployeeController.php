<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $q = trim((string) request('q', ''));
        $departmentId = request('department_id');
        $status = request('status');

        $employees = Employee::query()
            ->with(['department', 'user'])
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('user', function ($qUser) use ($q) {
                    $qUser->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                })->orWhere('position', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        return view('employees.index', [
            'employees' => $employees,
            'departments' => $departments,
            'filters' => [
                'q' => $q,
                'department_id' => $departmentId,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create', [
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'canSetRole' => auth()->user()?->role === 'admin',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validated();

        $actor = $request->user();
        $role = $actor->role === 'admin'
            ? ($validated['role'] ?? 'employee')
            : 'employee';

        $tempPassword = $validated['temp_password'] ?? Str::password(12);

        $employee = DB::transaction(function () use ($validated, $role, $tempPassword) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($tempPassword),
                'role' => $role,
            ]);

            return Employee::create([
                'user_id' => $user->id,
                'department_id' => $validated['department_id'] ?? null,
                'position' => $validated['position'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'join_date' => $validated['join_date'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('employees.show', $employee)
            ->with('status', 'Employee created. Temporary password: '.$tempPassword);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::query()
            ->with(['department', 'user'])
            ->findOrFail($id);

        return view('employees.show', [
            'employee' => $employee,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::query()
            ->with(['department', 'user'])
            ->findOrFail($id);

        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'canSetRole' => auth()->user()?->role === 'admin',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, string $id)
    {
        $employee = Employee::query()->with('user')->findOrFail($id);
        $validated = $request->validated();

        $actor = $request->user();
        $role = $actor->role === 'admin'
            ? ($validated['role'] ?? $employee->user->role)
            : $employee->user->role;

        DB::transaction(function () use ($employee, $validated, $role) {
            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $role,
            ]);

            $employee->update([
                'department_id' => $validated['department_id'] ?? null,
                'position' => $validated['position'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'join_date' => $validated['join_date'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('employees.show', $employee)
            ->with('status', 'Employee updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::query()->with('user')->findOrFail($id);
        $employee->user->delete();

        return redirect()
            ->route('employees.index')
            ->with('status', 'Employee deleted.');
    }
}
