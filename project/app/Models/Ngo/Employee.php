<?php

namespace App\Models\Ngo;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'branch_id', 'admin_id', 'employee_id', 'name', 'gender', 'designation',
        'department', 'join_date', 'phone', 'email', 'address', 'nid_number', 'photo',
        'basic_salary', 'house_rent', 'medical_allowance', 'transport_allowance', 'other_allowance',
        'bank_account', 'bank_name', 'status', 'resign_date',
        'password', 'login_enabled', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['join_date' => 'date', 'resign_date' => 'date', 'last_login_at' => 'datetime', 'login_enabled' => 'boolean'];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function attendance() { return $this->hasMany(Attendance::class); }
    public function salaryItems() { return $this->hasMany(SalarySheetItem::class); }
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }

    public function getGrossSalaryAttribute(): float
    {
        return $this->basic_salary + $this->house_rent + $this->medical_allowance
            + $this->transport_allowance + $this->other_allowance;
    }

    public static function generateId(int $branchId): string
    {
        $prefix = 'EMP' . str_pad($branchId, 2, '0', STR_PAD_LEFT);
        $last = static::where('employee_id', 'like', $prefix . '%')->max('employee_id');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function tasks() { return $this->hasMany(EmployeeTask::class); }
    public function locationTrackings() { return $this->hasMany(EmployeeLocationTracking::class); }
}
