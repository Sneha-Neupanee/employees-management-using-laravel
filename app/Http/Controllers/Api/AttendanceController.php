<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $employeeId = Employee::query()->where('user_id', $request->user()->id)->value('id');
        if (! $employeeId) {
            abort(403);
        }

        $today = Carbon::today()->toDateString();

        $row = DB::transaction(function () use ($employeeId, $today) {
            return Attendance::query()->firstOrCreate(
                ['employee_id' => $employeeId, 'date' => $today],
                [
                    'check_in_time' => Carbon::now()->format('H:i:s'),
                    'status' => 'present',
                ],
            );
        });

        return response()->json($row->fresh());
    }

    public function checkOut(Request $request)
    {
        $employeeId = Employee::query()->where('user_id', $request->user()->id)->value('id');
        if (! $employeeId) {
            abort(403);
        }

        $today = Carbon::today()->toDateString();

        $row = Attendance::query()
            ->where('employee_id', $employeeId)
            ->whereDate('date', $today)
            ->first();

        if (! $row) {
            return response()->json(['message' => 'Check-in first.'], 422);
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
        $viewerEmployeeId = Employee::query()->where('user_id', $viewer->id)->value('id');
        $employeeId = $request->integer('employee_id') ?: $viewerEmployeeId;

        if (! $employeeId) {
            abort(403);
        }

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
