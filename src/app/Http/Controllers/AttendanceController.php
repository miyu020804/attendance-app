<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        $status = '勤務外';

        if ($attendance) {
            if (! is_null($attendance->clock_out_at)) {
                $status = '退勤済';
            } elseif (! is_null($attendance->clock_in_at)) {
                $status = '出勤中';
            } elseif (! is_null($attendance->clock_in_at)) {
                $status = '休憩中';
            }

        }

        return view('create', compact('attendance', 'status'));
    }

    public function clockIn(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $already = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->exists();

        if ($already) {
            return back()->with('error', '今日はすでに出勤済みです。');
        }

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => $today->toDateString(),
            'clock_in_at' => Carbon::now(),
        ]);

        return redirect()->route('attendance.index');
    }
    public function clockOut()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        if (!$attendance || ! is_null($attendance->clock_out_at)) {
            return back()->with('error', '退勤できる勤怠がありません');
        }

        $attendance->update([
            'clock_out_at' => Carbon::now(),
        ]);
        return redirect()->route('attendance.index');
    }

    public function breakStart()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', '出勤していません。');
        }

        if (!is_null($attendance->break_start_at) && is_null($attendance->break_end_at)) {
            return redirect()->route('attendance.index');
        }

        $attendance->update([
            'break_start_at' => Carbon::now(),
            'break_end_at' => null,
        ]);

        return redirect()->route('attendance.index');
    }

    public function breakEnd()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        if (
            !$attendance ||
            is_null($attendance->break_start_at)
        ) {
            return back()->with('error', '休憩が開始されていません。');
        }

        if (!is_null($attendance->break_end_at)) {
            return redirect()->route('attendance.index');
        }

        $attendance->update([
            'break_end_at' => Carbon::now(),
        ]);

        return redirect()->route('attendance.index');
    }
}
