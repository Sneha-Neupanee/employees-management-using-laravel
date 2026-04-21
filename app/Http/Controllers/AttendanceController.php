<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    private function resolveEmployeeIdFor(User $user): int
    {
        return Employee::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'active'],
        )->id;
    }

    public function index(Request $request)
    {
        $viewer = $request->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);

        $employeeId = $request->integer('employee_id') ?: $viewerEmployeeId;

        if ($employeeId !== $viewerEmployeeId && ! in_array($viewer->role, ['admin', 'manager'], true)) {
            abort(403);
        }

        $today = Carbon::today();

        $todayRow = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        $logs = Attendance::query()
            ->where('employee_id', $employeeId)
            ->orderByDesc('date')
            ->limit(14)
            ->get();

        $employee = Employee::query()->with(['user', 'department'])->findOrFail($employeeId);

        return view('attendance.index', [
            'employee' => $employee,
            'todayRow' => $todayRow,
            'logs' => $logs,
            'today' => $today,
            'viewerCanSwitch' => in_array($viewer->role, ['admin', 'manager'], true),
            'employeesForSwitch' => in_array($viewer->role, ['admin', 'manager'], true)
                ? Employee::query()->with('user')->orderByDesc('id')->limit(25)->get()
                : collect(),
        ]);
    }

    public function monthly(Request $request)
    {
        $viewer = $request->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $employeeId = $request->integer('employee_id') ?: $viewerEmployeeId;

        if ($employeeId !== $viewerEmployeeId && ! in_array($viewer->role, ['admin', 'manager'], true)) {
            abort(403);
        }

        $month = $request->string('month')->toString();
        $start = $month ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : Carbon::now()->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $rows = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($r) => $r->date->format('Y-m-d'));

        $days = collect();
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->format('Y-m-d');
            $days->push([
                'date' => $d->copy(),
                'row' => $rows->get($key),
            ]);
        }

        $employee = Employee::query()->with(['user', 'department'])->findOrFail($employeeId);

        return view('attendance.monthly', [
            'employee' => $employee,
            'start' => $start,
            'days' => $days,
        ]);
    }

    public function checkIn(Request $request)
    {
        $viewer = $request->user();
        $employeeId = $this->resolveEmployeeIdFor($viewer);

        $today = Carbon::today()->toDateString();

        $existing = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        if ($existing && $existing->check_in_time) {
            return redirect()
                ->route('attendance.index')
                ->with('status', 'You have already checked in today at '.$existing->check_in_time.'.');
        }

        DB::transaction(function () use ($employeeId, $today) {
            $now = Carbon::now();
            $lateThreshold = Carbon::today()->setTime(10, 15);

            Attendance::query()->firstOrCreate(
                ['employee_id' => $employeeId, 'date' => $today],
                [
                    'check_in_time' => $now->format('H:i:s'),
                    'status' => $now->greaterThan($lateThreshold) ? 'late' : 'present',
                ],
            );
        });

        return redirect()->route('attendance.index')->with('status', 'Checked in.');
    }

    public function checkOut(Request $request)
    {
        $viewer = $request->user();
        $employeeId = $this->resolveEmployeeIdFor($viewer);

        $today = Carbon::today()->toDateString();

        $row = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        if (! $row) {
            return redirect()->route('attendance.index')->with('status', 'You must check in first.');
        }

        if ($row->check_out_time) {
            return redirect()->route('attendance.index')->with('status', 'Already checked out.');
        }

        $row->update([
            'check_out_time' => Carbon::now()->format('H:i:s'),
        ]);

        return redirect()->route('attendance.index')->with('status', 'Checked out.');
    }
}
