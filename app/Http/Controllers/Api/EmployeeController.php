<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeRole(request(), ['admin', 'manager']);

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
            ->paginate(15);

        return response()->json($employees);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeRole($request, ['admin']);

        $isAdmin = $request->user()->role === 'admin';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => array_values(array_filter([
                $isAdmin ? 'required' : 'nullable',
                'string',
                Rule::in(['admin', 'manager', 'employee']),
            ])),
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'join_date' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'temp_password' => ['nullable', 'string', 'min:8', 'max:100'],
        ]);

        $role = $isAdmin ? ($validated['role'] ?? 'employee') : 'employee';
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
        })->load(['department', 'user']);

        return response()->json([
            'employee' => $employee,
            'temp_password' => $tempPassword,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorizeRole(request(), ['admin', 'manager']);

        return response()->json(
            Employee::query()->with(['department', 'user'])->findOrFail($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizeRole($request, ['admin', 'manager']);

        $employee = Employee::query()->with('user')->findOrFail($id);
        $isAdmin = $request->user()->role === 'admin';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user_id)],
            'role' => array_values(array_filter([
                $isAdmin ? 'required' : 'nullable',
                'string',
                Rule::in(['admin', 'manager', 'employee']),
            ])),
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'join_date' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $role = $isAdmin ? ($validated['role'] ?? $employee->user->role) : $employee->user->role;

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

        return response()->json($employee->fresh()->load(['department', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorizeRole(request(), ['admin']);

        $employee = Employee::query()->with('user')->findOrFail($id);
        $employee->user->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function authorizeRole(Request $request, array $roles): void
    {
        $user = $request->user();

        if (! $user || ! in_array((string) $user->role, $roles, true)) {
            abort(403, 'You are not authorized to access this module.');
        }
    }
}
