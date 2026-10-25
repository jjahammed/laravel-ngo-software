<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoanPenalty extends Model
{
    protected $fillable = [
        'loan_id', 'loan_schedule_id', 'member_id',
        'days_overdue', 'penalty_amount', 'status', 'generated_date', 'paid_date',
    ];

    protected $casts = ['generated_date' => 'date', 'paid_date' => 'date'];

    public function loan() { return $this->belongsTo(Loan::class); }
    public function schedule() { return $this->belongsTo(LoanSchedule::class, 'loan_schedule_id'); }
}
