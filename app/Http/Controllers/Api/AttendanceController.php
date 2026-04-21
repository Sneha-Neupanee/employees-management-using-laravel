<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

    public function checkIn(Request $request)
    {
        $employeeId = $this->resolveEmployeeIdFor($request->user());

        $today = Carbon::today()->toDateString();

        $existing = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        if ($existing && $existing->check_in_time) {
            return response()->json([
                'message' => 'You have already checked in today at '.$existing->check_in_time.'.',
            ], 422);
        }

        $row = DB::transaction(function () use ($employeeId, $today) {
            $now = Carbon::now();
            $lateThreshold = Carbon::today()->setTime(10, 15);

            return Attendance::query()->firstOrCreate(
                ['employee_id' => $employeeId, 'date' => $today],
                [
                    'check_in_time' => $now->format('H:i:s'),
                    'status' => $now->greaterThan($lateThreshold) ? 'late' : 'present',
                ],
            );
        });

        return response()->json($row->fresh());
    }

    public function checkOut(Request $request)
    {
        $employeeId = $this->resolveEmployeeIdFor($request->user());

        $today = Carbon::today()->toDateString();

        $row = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        if (! $row) {
            return response()->json(['message' => 'You must check in first.'], 422);
        }

        if ($row->check_out_time) {
            return response()->json(['message' => 'Already checked out.'], 422);
        }

        $row->update([
            'check_out_time' => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json($row->fresh());
    }

    public function logs(Request $request)
    {
        $viewer = $request->user();
        $viewerEmployeeId = $this->resolveEmployeeIdFor($viewer);
        $employeeId = $request->integer('employee_id') ?: $viewerEmployeeId;

        if ($employeeId !== $viewerEmployeeId && ! in_array($viewer->role, ['admin', 'manager'], true)) {
            abort(403);
        }

        $from = $request->date('from')?->format('Y-m-d');
        $to = $request->date('to')?->format('Y-m-d');

        $q = Attendance::query()
            ->where('employee_id', $employeeId)
            ->orderByDesc('date');

        if ($from) {
            $q->whereDate('date', '>=', $from);
        }
        if ($to) {
            $q->whereDate('date', '<=', $to);
        }

        return response()->json($q->paginate(31));
    }
}
