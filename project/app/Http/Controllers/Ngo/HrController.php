<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Attendance;
use App\Models\Ngo\Employee;
use App\Models\Ngo\LeaveRequest;
use App\Models\Ngo\SalarySheet;
use App\Models\Ngo\SalarySheetItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HrController extends NgoBaseController
{
    // ======================== EMPLOYEES ========================

    public function employees(Request $request)
    {
        $employees = Employee::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('employee_id', 'like', "%$s%"))
            ->latest()->paginate(20)->withQueryString();

        $branches = $this->branches();
        return view('ngo.hr.employees', compact('employees', 'branches'));
    }

    public function createEmployee()
    {
        $branches = $this->branches();
        return view('ngo.hr.employee_form', ['employee' => new Employee(), 'branches' => $branches]);
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:191',
            'gender' => 'required|in:male,female,other',
            'designation' => 'required|string|max:100',
            'department' => 'nullable|string|max:100',
            'join_date' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'nid_number' => 'nullable|string|max:30',
            'basic_salary' => 'required|numeric|min:0',
            'house_rent' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'other_allowance' => 'nullable|numeric|min:0',
            'bank_account' => 'nullable|string|max:30',
            'bank_name' => 'nullable|string|max:100',
            'photo' => 'nullable|image|max:2048',
        ]);

        $validated['employee_id'] = Employee::generateId($validated['branch_id'] ?? 0);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee = Employee::create($validated);
        $this->audit('create', 'HR', "Added employee: {$employee->name}");
        return $this->success('Employee added.', redirect()->route('ngo.hr.employees'));
    }

    public function editEmployee(Employee $employee)
    {
        $branches = $this->branches();
        return view('ngo.hr.employee_form', compact('employee', 'branches'));
    }

    public function setCredentials(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'password' => 'nullable|string|min:6',
            'login_enabled' => 'nullable|boolean',
        ]);

        $update = ['login_enabled' => $request->boolean('login_enabled')];
        if (!empty($validated['password'])) {
            $update['password'] = Hash::make($validated['password']);
        }
        $employee->update($update);
        $this->audit('update', 'HR', "Updated login credentials for {$employee->employee_id}");
        return $this->success('কর্মচারীর লগইন তথ্য হালনাগাদ হয়েছে।');
    }

    public function updateEmployee(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'designation' => 'required|string|max:100',
            'department' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'basic_salary' => 'required|numeric|min:0',
            'house_rent' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'other_allowance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,resigned,terminated',
            'resign_date' => 'nullable|date',
        ]);

        if ($request->hasFile('photo')) {
            if ($employee->photo) Storage::disk('public')->delete($employee->photo);
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($validated);
        return $this->success('Employee updated.', redirect()->route('ngo.hr.employees'));
    }

    // ======================== ATTENDANCE ========================

    public function attendance(Request $request)
    {
        $date = $request->date ?? today()->toDateString();
        $branchId = $request->branch_id;

        $employees = Employee::where('status', 'active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->with(['attendance' => fn($q) => $q->whereDate('attendance_date', $date)])
            ->get();

        $branches = $this->branches();
        return view('ngo.hr.attendance', compact('employees', 'date', 'branches'));
    }

    public function saveAttendance(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.employee_id' => 'required|exists:employees,id',
            'attendance.*.status' => 'required|in:present,absent,late,half_day,holiday,leave,weekend',
            'attendance.*.attendance_type' => 'nullable|in:office,field_duty,remote',
            'attendance.*.check_in' => 'nullable|date_format:H:i',
            'attendance.*.check_out' => 'nullable|date_format:H:i',
        ]);

        foreach ($validated['attendance'] as $entry) {
            $checkIn = $entry['check_in'] ?? null;
            $checkOut = $entry['check_out'] ?? null;
            $workingHours = Attendance::calcWorkingHours($checkIn, $checkOut);
            $lateMinutes = $this->calcLateMinutes($checkIn);

            $existing = Attendance::where('employee_id', $entry['employee_id'])
                ->whereDate('attendance_date', $validated['date'])
                ->first();

            Attendance::updateOrCreate(
                ['employee_id' => $entry['employee_id'], 'attendance_date' => $validated['date']],
                [
                    'attendance_code' => $existing?->attendance_code ?? Attendance::generateCode(),
                    'attendance_type' => $entry['attendance_type'] ?? 'office',
                    'status' => $entry['status'],
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'late_minutes' => $lateMinutes,
                    'working_hours' => $workingHours,
                    'marked_by' => auth('admin')->id(),
                ]
            );
        }

        $this->audit('save', 'HR', "Attendance saved for {$validated['date']}");
        return $this->success('Attendance saved.');
    }

    public function attendanceList(Request $request)
    {
        $records = Attendance::with('employee.branch')
            ->when($request->employee_id, fn($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->branch_id, fn($q) => $q->whereHas('employee', fn($q2) => $q2->where('branch_id', $request->branch_id)))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->attendance_type, fn($q) => $q->where('attendance_type', $request->attendance_type))
            ->when($request->from, fn($q) => $q->whereDate('attendance_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('attendance_date', '<=', $request->to))
            ->latest('attendance_date')
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.hr.attendance_list', compact('records', 'branches', 'employees'));
    }

    // ======================== SALARY ========================

    public function salarySheets(Request $request)
    {
        $sheets = SalarySheet::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->latest()->paginate(20)->withQueryString();
        $branches = $this->branches();
        return view('ngo.hr.salary_sheets', compact('sheets', 'branches'));
    }

    public function generateSalarySheet(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'month_year' => 'required|date_format:Y-m',
        ]);

        $existing = SalarySheet::where($validated)->first();
        if ($existing) return $this->error('Salary sheet already exists for this month.');

        DB::transaction(function () use ($validated) {
            $sheet = SalarySheet::create([
                ...$validated,
                'created_by' => auth('admin')->id(),
            ]);

            $employees = Employee::where('status', 'active')
                ->when($validated['branch_id'] ?? null, fn($q) => $q->where('branch_id', $validated['branch_id']))
                ->get();

            [$year, $month] = explode('-', $validated['month_year']);
            $workingDays = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);
            $totalPayable = 0;

            foreach ($employees as $emp) {
                $presentDays = Attendance::where('employee_id', $emp->id)
                    ->whereYear('attendance_date', $year)
                    ->whereMonth('attendance_date', $month)
                    ->whereIn('status', ['present', 'half_day'])
                    ->count();

                $gross = $emp->gross_salary;
                $net = round($gross * ($presentDays / max($workingDays, 1)), 2);
                $totalPayable += $net;

                SalarySheetItem::create([
                    'salary_sheet_id' => $sheet->id,
                    'employee_id' => $emp->id,
                    'working_days' => $workingDays,
                    'present_days' => $presentDays,
                    'basic' => $emp->basic_salary,
                    'house_rent' => $emp->house_rent,
                    'medical' => $emp->medical_allowance,
                    'transport' => $emp->transport_allowance,
                    'other_allowance' => $emp->other_allowance,
                    'gross_salary' => $gross,
                    'net_salary' => $net,
                ]);
            }

            $sheet->update(['total_payable' => $totalPayable]);
        });

        return $this->success('Salary sheet generated.', redirect()->route('ngo.hr.salary_sheets'));
    }

    public function showSalarySheet(SalarySheet $sheet)
    {
        $sheet->load(['branch', 'items.employee']);
        return view('ngo.hr.salary_sheet_show', compact('sheet'));
    }

    // ======================== LEAVES ========================

    public function leaves(Request $request)
    {
        $leaves = LeaveRequest::with('employee')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(20)->withQueryString();
        return view('ngo.hr.leaves', compact('leaves'));
    }

    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|in:casual,sick,annual,maternity,paternity,without_pay,other',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'nullable|string',
        ]);

        $from = \Carbon\Carbon::parse($validated['from_date']);
        $to = \Carbon\Carbon::parse($validated['to_date']);
        $validated['total_days'] = $from->diffInDays($to) + 1;
        $validated['application_number'] = $this->generateLeaveApplicationNumber();
        $validated['applied_date'] = today()->toDateString();

        $leave = LeaveRequest::forceCreate($validated);
        $this->audit('create', 'HR', "Leave application {$leave->application_number} submitted");
        return $this->success('Leave request submitted.', redirect()->route('ngo.hr.leaves'));
    }

    public function showLeave(LeaveRequest $leave)
    {
        $leave->load('employee.branch');

        return view('ngo.hr.leave_show', compact('leave'));
    }

    public function approveLeave(LeaveRequest $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth('admin')->id(),
            'approved_at' => now(),
            'approval_date' => today(),
        ]);
        return $this->success('Leave approved.');
    }

    public function rejectLeave(LeaveRequest $leave)
    {
        $leave->update(['status' => 'rejected', 'approved_by' => auth('admin')->id()]);
        return $this->success('Leave rejected.');
    }

    private function calcLateMinutes(?string $checkIn): int
    {
        if (!$checkIn) {
            return 0;
        }

        $officeStart = \Carbon\Carbon::parse('09:00');
        $arrival = \Carbon\Carbon::parse($checkIn);

        if ($arrival->lte($officeStart)) {
            return 0;
        }

        return $officeStart->diffInMinutes($arrival);
    }

    private function generateLeaveApplicationNumber(): string
    {
        $prefix = 'LV' . date('Ym');
        $last = LeaveRequest::where('application_number', 'like', $prefix . '%')->max('application_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
