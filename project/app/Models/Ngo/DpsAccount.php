<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class DpsAccount extends Model
{
    protected $table = 'dps_accounts';
    protected $fillable = [
        'member_id', 'branch_id', 'scheme_id', 'account_number',
        'installment_amount', 'installment_frequency', 'duration_months',
        'interest_rate', 'start_date', 'maturity_date',
        'total_deposited', 'total_interest', 'maturity_amount',
        'status', 'close_date', 'remarks',
    ];

    protected $casts = [
        'start_date' => 'date',
        'maturity_date' => 'date',
        'close_date' => 'date',
    ];

    public const STATUS_LABELS = [
        'active' => 'সক্রিয়',
        'matured' => 'পরিপক্ক',
        'closed' => 'বন্ধ',
        'defaulted' => 'খেলাপি',
    ];

    public const FREQ_LABELS = [
        'daily' => 'দৈনিক',
        'weekly' => 'সাপ্তাহিক',
        'monthly' => 'মাসিক',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }
    public function installments() { return $this->hasMany(DpsInstallment::class); }

    public static function generateAccountNumber(int $branchId): string
    {
        $prefix = 'DPS' . str_pad($branchId, 3, '0', STR_PAD_LEFT) . date('Y');
        $last = static::where('account_number', 'like', $prefix . '%')->max('account_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    public function getPaidInstallmentsCountAttribute(): int
    {
        return $this->installments()->where('status', 'paid')->count();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
