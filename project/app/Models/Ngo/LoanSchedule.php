<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoanSchedule extends Model
{
    protected $fillable = [
        'loan_id', 'installment_no', 'due_date',
        'principal', 'interest', 'total_due', 'paid_amount', 'balance', 'status',
    ];

    protected $casts = ['due_date' => 'date'];

    public function loan() { return $this->belongsTo(Loan::class); }
    public function penalties() { return $this->hasMany(LoanPenalty::class); }
}
