<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $totalEmployees = Employee::query()->count();
        $activeEmployees = Employee::query()->where('status', 'active')->count();
        $departmentsCount = Department::query()->count();

        $todayAttendance = Attendance::query()
            ->whereDate('date', $today)
            ->selectRaw("status, count(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status');

        $pendingLeaves = Leave::query()->where('status', 'pending')->count();

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'departmentsCount' => $departmentsCount,
            'todayAttendance' => $todayAttendance,
            'pendingLeaves' => $pendingLeaves,
            'today' => $today,
        ]);
    }
}

