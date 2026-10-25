<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model
{
    protected $fillable = [
        'loan_id', 'loan_schedule_id', 'member_id', 'branch_id',
        'principal_paid', 'interest_paid', 'penalty_paid', 'total_paid',
        'outstanding_after', 'payment_date', 'voucher_number',
        'payment_method', 'collected_by', 'created_by', 'remarks',
    ];

    protected $casts = ['payment_date' => 'date'];

    public function loan() { return $this->belongsTo(Loan::class); }
    public function schedule() { return $this->belongsTo(LoanSchedule::class, 'loan_schedule_id'); }
}
