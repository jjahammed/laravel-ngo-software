<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SalarySheetItem extends Model
{
    protected $fillable = [
        'salary_sheet_id', 'employee_id', 'working_days', 'present_days',
        'basic', 'house_rent', 'medical', 'transport', 'other_allowance',
        'gross_salary', 'loan_deduction', 'other_deduction', 'net_salary',
        'status', 'paid_date',
    ];

    protected $casts = ['paid_date' => 'date'];

    public function sheet() { return $this->belongsTo(SalarySheet::class, 'salary_sheet_id'); }
    public function employee() { return $this->belongsTo(Employee::class); }
}
