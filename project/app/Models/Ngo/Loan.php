<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'loan_application_id', 'member_id', 'branch_id', 'scheme_id',
        'loan_number', 'principal_amount', 'interest_rate', 'interest_method',
        'duration_months', 'processing_fee', 'total_payable', 'total_paid',
        'outstanding', 'total_interest_paid', 'total_penalty_paid',
        'disbursement_date', 'first_installment_date', 'last_installment_date',
        'disbursement_method', 'bank_account_no', 'status', 'disbursed_by', 'remarks',
    ];

    protected $casts = [
        'disbursement_date' => 'date',
        'first_installment_date' => 'date',
        'last_installment_date' => 'date',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }
    public function application() { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function schedules() { return $this->hasMany(LoanSchedule::class)->orderBy('installment_no'); }
    public function repayments() { return $this->hasMany(LoanRepayment::class)->orderBy('payment_date'); }
    public function penalties() { return $this->hasMany(LoanPenalty::class); }

    public static function generateNumber(): string
    {
        $prefix = 'LN' . date('Ym');
        $last = static::where('loan_number', 'like', $prefix . '%')->max('loan_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate EMI using Flat or Declining Balance method.
     */
    public static function calculateEmi(float $principal, float $annualRate, int $months, string $method = 'flat'): float
    {
        if ($months <= 0 || $annualRate <= 0) return $principal / max($months, 1);

        $monthlyRate = $annualRate / 12 / 100;

        if ($method === 'flat') {
            $totalInterest = $principal * ($annualRate / 100) * ($months / 12);
            return round(($principal + $totalInterest) / $months, 2);
        }

        // Declining / Reducing Balance
        return round($principal * $monthlyRate * pow(1 + $monthlyRate, $months) / (pow(1 + $monthlyRate, $months) - 1), 2);
    }
}
