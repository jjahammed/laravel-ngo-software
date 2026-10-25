<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\Attendance;
use App\Models\Ngo\EmployeeLocationTracking;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth('staff')->user();

        $month = $request->input('month', now()->format('Y-m'));
        [$year, $mon] = array_pad(explode('-', $month), 2, now()->month);

        $records = Attendance::where('employee_id', $employee->id)
            ->whereYear('attendance_date', (int) $year)
            ->whereMonth('attendance_date', (int) $mon)
            ->orderByDesc('attendance_date')
            ->paginate(31)
            ->withQueryString();

        $monthStats = Attendance::where('employee_id', $employee->id)
            ->whereYear('attendance_date', (int) $year)
            ->whereMonth('attendance_date', (int) $mon)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $todayTracking = EmployeeLocationTracking::where('employee_id', $employee->id)
            ->whereDate('tracking_date', today())
            ->whereNull('check_out_time')
            ->where('live_tracking_status', 'active')
            ->latest('id')
            ->first();

        return view('staff.attendance', compact('employee', 'records', 'month', 'monthStats', 'todayTracking'));
    }

    public function checkInForm()
    {
        $employee = auth('staff')->user();

        $activeTracking = EmployeeLocationTracking::where('employee_id', $employee->id)
            ->whereDate('tracking_date', today())
            ->whereNull('check_out_time')
            ->where('live_tracking_status', 'active')
            ->latest('id')
            ->first();

        return view('staff.checkin', compact('employee', 'activeTracking'));
    }

    public function checkIn(Request $request)
    {
        $employee = auth('staff')->user();

        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'gps_accuracy' => 'nullable|numeric|min:0',
            'location_address' => 'nullable|string',
            'device_name' => 'nullable|string|max:191',
            'internet_status' => 'nullable|in:online,offline',
            'battery_percentage' => 'nullable|integer|min:0|max:100',
            'check_in_selfie' => 'required|image|max:2048',
            'remarks' => 'nullable|string',
        ]);

        $now = now();

        $tracking = EmployeeLocationTracking::create([
            'location_code' => EmployeeLocationTracking::generateCode(),
            'employee_id' => $employee->id,
            'branch_id' => $employee->branch_id,
            'tracking_date' => $now->toDateString(),
            'check_in_time' => $now->format('H:i:s'),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'gps_accuracy' => $validated['gps_accuracy'] ?? null,
            'location_address' => $validated['location_address'] ?? null,
            'device_name' => $validated['device_name'] ?? null,
            'internet_status' => $validated['internet_status'] ?? null,
            'battery_percentage' => $validated['battery_percentage'] ?? null,
            'live_tracking_status' => 'active',
            'location_verification_status' => 'unverified',
            'check_in_selfie' => $request->file('check_in_selfie')->store('location_selfies', 'public'),
            'remarks' => $validated['remarks'] ?? null,
        ]);

        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'attendance_date' => $now->toDateString(),
        ]);

        if (! $attendance->exists) {
            $attendance->attendance_code = Attendance::generateCode();
            $attendance->attendance_type = 'field_duty';
        }

        if (! $attendance->check_in) {
            $attendance->check_in = $now->format('H:i:s');
        }

        $attendance->status = 'present';
        $attendance->gps_verification = true;
        $attendance->selfie = $tracking->check_in_selfie;
        $attendance->device_name = $validated['device_name'] ?? $attendance->device_name;
        $attendance->ip_address = $request->ip();
        $attendance->save();

        return redirect()->route('staff.attendance')->with('success', 'চেক-ইন সম্পন্ন হয়েছে।');
    }

    public function checkOut(EmployeeLocationTracking $tracking, Request $request)
    {
        $employee = auth('staff')->user();

        abort_if($tracking->employee_id !== $employee->id, 403);

        $now = now();

        $tracking->update([
            'check_out_time' => $now->format('H:i:s'),
            'live_tracking_status' => 'inactive',
        ]);

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $tracking->tracking_date)
            ->first();

        if ($attendance) {
            $attendance->check_out = $now->format('H:i:s');
            $attendance->working_hours = Attendance::calcWorkingHours($attendance->check_in, $attendance->check_out);
            $attendance->save();
        }

        return redirect()->route('staff.attendance')->with('success', 'চেক-আউট সম্পন্ন হয়েছে।');
    }
}
