<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveStatusRequest;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;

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

        $query = Leave::query()->with(['employee.user', 'employee.department'])->latest('id');

        if ($viewer->role === 'manager') {
            $query->whereHas('employee', function ($q) use ($viewerEmployee) {
                $q->where('department_id', $viewerEmployee?->department_id);
            });
        } elseif ($viewer->role !== 'admin') {
            $query->where('employee_id', $viewerEmployeeId);
        }

        $leaves = $query->paginate(12);

        return view('leaves.index', [
            'leaves' => $leaves,
            'viewerCanReview' => in_array($viewer->role, ['admin', 'manager'], true),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $viewer = request()->user();
        $this->resolveEmployeeIdFor($viewer);

        return view('leaves.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeaveRequest $request)
    {
        $viewer = $request->user();
        $employeeId = $this->resolveEmployeeIdFor($viewer);

        $validated = $request->validated();

        $leave = Leave::create([
            'employee_id' => $employeeId,
            'leave_type' => $validated['leave_type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('leaves.show', $leave)
            ->with('status', 'Leave request submitted.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $viewer = request()->user();
        $leave = Leave::query()->with(['employee.user', 'employee.department'])->findOrFail($id);

        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $viewerEmployee = Employee::query()->find($viewerEmployeeId);

        if ($viewer->role === 'manager') {
            if ($leave->employee?->department_id !== $viewerEmployee?->department_id) {
                abort(403, 'You are not authorized to access this module.');
            }
        } elseif ($viewer->role !== 'admin' && $leave->employee_id !== $viewerEmployeeId) {
            abort(403);
        }

        return view('leaves.show', [
            'leave' => $leave,
            'viewerCanReview' => in_array($viewer->role, ['admin', 'manager'], true),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function updateStatus(UpdateLeaveStatusRequest $request, string $id)
    {
        $viewer = $request->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $viewerEmployee = Employee::query()->find($viewerEmployeeId);

        $leave = Leave::query()->findOrFail($id);
        $validated = $request->validated();

        if ($viewer->role === 'manager' && $leave->employee?->department_id !== $viewerEmployee?->department_id) {
            abort(403, 'You are not authorized to access this module.');
        }

        if ($leave->status !== 'pending') {
            return redirect()
                ->route('leaves.show', $leave)
                ->with('status', 'This request is already processed.');
        }

        $leave->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('leaves.show', $leave)
            ->with('status', $validated['status'] === 'approved' ? 'Approved.' : 'Rejected.');
    }
}
