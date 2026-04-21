<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveController extends Controller
{
    private function resolveEmployeeIdFor(User $user): int
    {
        return Employee::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'active'],
        )->id;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viewer = request()->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $viewerEmployee = Employee::query()->find($viewerEmployeeId);

        $q = Leave::query()->with(['employee.user', 'employee.department'])->latest('id');

        if ($viewer->role === 'manager') {
            $q->whereHas('employee', function ($query) use ($viewerEmployee) {
                $query->where('department_id', $viewerEmployee?->department_id);
            });
        } elseif ($viewer->role !== 'admin') {
            $q->where('employee_id', $viewerEmployeeId);
        }

        return response()->json($q->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $employeeId = $this->resolveEmployeeIdFor($request->user());

        $validated = $request->validate([
            'leave_type' => ['required', 'string', 'max:40', Rule::in(['casual', 'sick', 'work_from_home', 'unpaid', 'other'])],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        $overlap = Leave::query()
            ->where('employee_id', $employeeId)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('from_date', [$validated['from_date'], $validated['to_date']])
                    ->orWhereBetween('to_date', [$validated['from_date'], $validated['to_date']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('from_date', '<=', $validated['from_date'])
                            ->where('to_date', '>=', $validated['to_date']);
                    });
            })
            ->exists();

        if ($overlap) {
            return response()->json(['message' => 'You already have a leave request for this date range.'], 422);
        }

        $leave = Leave::create([
            'employee_id' => $employeeId,
            'leave_type' => $validated['leave_type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json($leave->load(['employee.user', 'employee.department']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $viewer = request()->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $viewerEmployee = Employee::query()->find($viewerEmployeeId);

        $leave = Leave::query()->with(['employee.user', 'employee.department'])->findOrFail($id);

        if ($viewer->role === 'manager') {
            if ($leave->employee?->department_id !== $viewerEmployee?->department_id) {
                abort(403, 'You are not authorized to access this module.');
            }
        } elseif ($viewer->role !== 'admin' && $leave->employee_id !== $viewerEmployeeId) {
            abort(403);
        }

        return response()->json($leave);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $viewer = $request->user();
        if (! in_array($viewer->role, ['admin', 'manager'], true)) {
            abort(403);
        }

        $leave = Leave::query()->findOrFail($id);
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $viewerEmployee = Employee::query()->find($viewerEmployeeId);

        if ($viewer->role === 'manager' && $leave->employee?->department_id !== $viewerEmployee?->department_id) {
            abort(403, 'You are not authorized to access this module.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['approved', 'rejected'])],
        ]);

        if ($leave->status !== 'pending') {
            return response()->json(['message' => 'Already processed.'], 422);
        }

        $leave->update(['status' => $validated['status']]);

        return response()->json($leave->fresh()->load(['employee.user', 'employee.department']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(405);
    }
}
