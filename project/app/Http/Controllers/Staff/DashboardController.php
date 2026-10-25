<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\Attendance;
use App\Models\Ngo\EmployeeTask;
use App\Models\Ngo\LeaveRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = auth('staff')->user();
        $employeeId = $employee->id;

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $today = now()->toDateString();
        $daysElapsed = max(1, now()->day);

        $presentDays = Attendance::where('employee_id', $employeeId)
            ->whereBetween('attendance_date', [$monthStart, $today])
            ->whereIn('status', ['present', 'late', 'half_day'])
            ->count();

        $totalTasks = EmployeeTask::where('employee_id', $employeeId)->count();
        $pendingTasks = EmployeeTask::where('employee_id', $employeeId)
            ->whereIn('task_status', ['pending', 'in_progress'])
            ->count();
        $completedTasks = EmployeeTask::where('employee_id', $employeeId)
            ->where('task_status', 'completed')
            ->count();

        $pendingLeaves = LeaveRequest::where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->count();

        $attendancePercent = $daysElapsed > 0 ? round(($presentDays / $daysElapsed) * 100) : 0;
        if ($attendancePercent > 100) {
            $attendancePercent = 100;
        }

        $recentTasks = EmployeeTask::where('employee_id', $employeeId)
            ->latest('created_at')
            ->take(5)
            ->get();

        $recentAttendance = Attendance::where('employee_id', $employeeId)
            ->latest('attendance_date')
            ->take(7)
            ->get();

        return view('staff.dashboard', compact(
            'employee', 'presentDays', 'totalTasks', 'pendingTasks', 'completedTasks',
            'pendingLeaves', 'attendancePercent', 'recentTasks', 'recentAttendance'
        ));
    }
}
