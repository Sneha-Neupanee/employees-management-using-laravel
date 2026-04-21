<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viewer = request()->user();
        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        $q = Leave::query()->with(['employee.user', 'employee.department'])->latest('id');

        if ($viewer->role !== 'admin') {
            if (! $viewerEmployeeId) {
                abort(403);
            }
            $q->where('employee_id', $viewerEmployeeId);
        }

        return response()->json($q->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $employeeId = Employee::query()->where('user_id', $request->user()->id)->value('id');
        if (! $employeeId) {
            abort(403);
        }

        $validated = $request->validate([
            'leave_type' => ['required', 'string', 'max:40', Rule::in(['casual', 'sick', 'work_from_home', 'unpaid', 'other'])],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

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
        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        $leave = Leave::query()->with(['employee.user', 'employee.department'])->findOrFail($id);

        if ($viewer->role !== 'admin' && $leave->employee_id !== $viewerEmployeeId) {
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
        if ($viewer->role !== 'admin') {
            abort(403);
        }

        $leave = Leave::query()->findOrFail($id);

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
