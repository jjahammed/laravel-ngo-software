<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    protected $fillable = [
        'member_id', 'branch_id', 'scheme_id', 'application_number',
        'requested_amount', 'duration_months', 'purpose', 'purpose_details',
        'collateral', 'collateral_details', 'status',
        'submitted_by', 'verified_by', 'approved_by',
        'verified_at', 'approved_at', 'rejection_reason', 'remarks', 'application_date',
    ];

    protected $casts = [
        'application_date' => 'date',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }
    public function guarantors() { return $this->hasMany(LoanGuarantor::class); }
    public function loan() { return $this->hasOne(Loan::class); }

    public static function generateNumber(): string
    {
        $prefix = 'LA' . date('Ym');
        $last = static::where('application_number', 'like', $prefix . '%')->max('application_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
