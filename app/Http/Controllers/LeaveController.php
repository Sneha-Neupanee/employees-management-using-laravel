<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveStatusRequest;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viewer = request()->user();
        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        $query = Leave::query()->with(['employee.user', 'employee.department'])->latest('id');

        if ($viewer->role !== 'admin') {
            if (! $viewerEmployeeId) {
                abort(403);
            }
            $query->where('employee_id', $viewerEmployeeId);
        }

        $leaves = $query->paginate(12);

        return view('leaves.index', [
            'leaves' => $leaves,
            'viewerIsAdmin' => $viewer->role === 'admin',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $viewer = request()->user();
        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        if (! $viewerEmployeeId) {
            abort(403);
        }

        return view('leaves.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeaveRequest $request)
    {
        $viewer = $request->user();
        $employeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        if (! $employeeId) {
            abort(403);
        }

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

        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');

        if ($viewer->role !== 'admin' && $leave->employee_id !== $viewerEmployeeId) {
            abort(403);
        }

        return view('leaves.show', [
            'leave' => $leave,
            'viewerIsAdmin' => $viewer->role === 'admin',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function updateStatus(UpdateLeaveStatusRequest $request, string $id)
    {
        $leave = Leave::query()->findOrFail($id);
        $validated = $request->validated();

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
