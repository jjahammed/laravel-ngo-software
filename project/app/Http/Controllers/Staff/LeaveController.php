<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LeaveController extends Controller
{
    public function index()
    {
        $employee = auth('staff')->user();

        $leaves = LeaveRequest::where('employee_id', $employee->id)
            ->latest('created_at')
            ->paginate(15);

        return view('staff.leaves', compact('leaves'));
    }

    public function store(Request $request)
    {
        $employee = auth('staff')->user();

        $validated = $request->validate([
            'leave_type' => 'required|in:casual,sick,annual,maternity,paternity,without_pay,other',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
        ]);

        $from = Carbon::parse($validated['from_date']);
        $to = Carbon::parse($validated['to_date']);
        $totalDays = $from->diffInDays($to) + 1;

        LeaveRequest::create([
            'application_number' => LeaveRequest::generateApplicationNumber(),
            'employee_id' => $employee->id,
            'leave_type' => $validated['leave_type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'applied_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        return redirect()->route('staff.leaves')->with('success', 'ছুটির আবেদন জমা হয়েছে।');
    }
}
