<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $user = $request->user();
        $role = $user->role;
        $employeeId = Employee::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'active'],
        )->id;

        $isEmployee = $role === 'employee';
        $totalEmployees = $isEmployee ? 1 : Employee::query()->count();
        $activeEmployees = $isEmployee
            ? Employee::query()->whereKey($employeeId)->where('status', 'active')->count()
            : Employee::query()->where('status', 'active')->count();
        $departmentsCount = $isEmployee
            ? (int) Employee::query()->whereKey($employeeId)->whereNotNull('department_id')->exists()
            : Department::query()->count();

        $todayAttendanceQuery = Attendance::query()->whereDate('date', $today);
        if ($isEmployee) {
            $todayAttendanceQuery->where('employee_id', $employeeId);
        }

        $todayAttendance = $todayAttendanceQuery
            ->selectRaw("status, count(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status');

        $pendingLeaves = $isEmployee
            ? Leave::query()->where('employee_id', $employeeId)->where('status', 'pending')->count()
            : Leave::query()->where('status', 'pending')->count();

        $roleDetails = [
            'admin' => [
                'label' => 'Admin',
                'description' => 'You have full control of the system.',
                'overview' => 'HR Desk centralizes people operations, approvals, and reporting for your organization.',
                'actions' => [
                    ['label' => 'Manage Employees', 'route' => route('employees.index')],
                    ['label' => 'Manage Departments', 'route' => route('departments.index')],
                    ['label' => 'Approve Leaves', 'route' => route('leaves.index')],
                    ['label' => 'View Attendance Reports', 'route' => route('attendance.monthly')],
                ],
            ],
            'manager' => [
                'label' => 'Manager',
                'description' => 'You can manage employees and approvals for your team.',
                'overview' => 'HR Desk helps you run daily team operations with clear visibility into attendance and requests.',
                'actions' => [
                    ['label' => 'Manage Employees', 'route' => route('employees.index')],
                    ['label' => 'Approve Leaves', 'route' => route('leaves.index')],
                    ['label' => 'Track Attendance', 'route' => route('attendance.index')],
                ],
            ],
            'employee' => [
                'label' => 'Employee',
                'description' => 'You can manage your attendance and leave requests.',
                'overview' => 'HR Desk is your personal workspace for attendance, leave requests, and HR records.',
                'actions' => [
                    ['label' => 'Mark Attendance', 'route' => route('attendance.index')],
                    ['label' => 'Request Leave', 'route' => route('leaves.create')],
                    ['label' => 'View Personal Records', 'route' => route('dashboard')],
                ],
            ],
        ];

        $identity = $roleDetails[$role] ?? $roleDetails['employee'];

        $recentActivity = $this->buildRecentActivity($role, $employeeId);

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'departmentsCount' => $departmentsCount,
            'todayAttendance' => $todayAttendance,
            'pendingLeaves' => $pendingLeaves,
            'today' => $today,
            'isEmployee' => $isEmployee,
            'roleLabel' => $identity['label'],
            'roleDescription' => $identity['description'],
            'dashboardOverview' => $identity['overview'],
            'primaryActions' => $identity['actions'],
            'recentActivity' => $recentActivity,
        ]);
    }

    private function buildRecentActivity(string $role, int $employeeId): Collection
    {
        $attendanceQuery = Attendance::query()->latest('date')->limit(3);
        $leaveQuery = Leave::query()->latest('created_at')->limit(3);

        if ($role === 'employee') {
            $attendanceQuery->where('employee_id', $employeeId);
            $leaveQuery->where('employee_id', $employeeId);
        }

        $attendanceItems = $attendanceQuery->get()->map(function (Attendance $row) {
            return [
                'title' => 'Attendance marked as '.ucfirst($row->status),
                'meta' => $row->date->format('M j, Y'),
                'time' => $row->date->timestamp,
                'route' => route('attendance.index'),
            ];
        });

        $leaveItems = $leaveQuery->get()->map(function (Leave $leave) {
            return [
                'title' => 'Leave request '.ucfirst($leave->status),
                'meta' => $leave->created_at->format('M j, Y'),
                'time' => $leave->created_at->timestamp,
                'route' => route('leaves.show', $leave),
            ];
        });

        $items = $attendanceItems
            ->merge($leaveItems)
            ->sortByDesc('time')
            ->values()
            ->take(6);

        return $items;
    }
}

