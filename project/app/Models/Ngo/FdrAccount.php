<?php

namespace App\Models\Ngo;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class FdrAccount extends Model
{
    protected $table = 'fdr_accounts';

    protected $fillable = [
        'member_id', 'branch_id', 'scheme_id', 'account_number', 'plan_code',
        'account_type', 'principal_amount', 'opening_balance', 'interest_rate',
        'duration_months', 'deposit_tenure', 'custom_duration_months',
        'start_date', 'maturity_date', 'interest_earned', 'total_maturity',
        'auto_renewal', 'renewal_option', 'payment_method',
        'nominee_name', 'nominee_relation', 'nominee_dob', 'nominee_id_type',
        'nominee_id_number', 'nominee_phone', 'nominee_address',
        'nominee_photo', 'nominee_nid_photo',
        'status', 'close_date', 'closing_reason', 'certificate_number', 'remarks', 'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'maturity_date' => 'date',
        'close_date' => 'date',
        'nominee_dob' => 'date',
        'auto_renewal' => 'boolean',
        'opening_balance' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'total_maturity' => 'decimal:2',
        'interest_earned' => 'decimal:2',
    ];

    public const TENURE_MONTHS = [
        '3_months' => 3,
        '6_months' => 6,
        '1_year' => 12,
        '2_years' => 24,
        '3_years' => 36,
        '5_years' => 60,
    ];

    public const TENURE_LABELS = [
        '3_months' => '৩ মাস',
        '6_months' => '৬ মাস',
        '1_year' => '১ বছর',
        '2_years' => '২ বছর',
        '3_years' => '৩ বছর',
        '5_years' => '৫ বছর',
        'custom' => 'কাস্টম',
    ];

    public const STATUS_LABELS = [
        'pending' => 'অপেক্ষমান',
        'received' => 'গ্রহণকৃত',
        'active' => 'সক্রিয়',
        'matured' => 'পরিপক্ক',
        'closed' => 'বন্ধ',
        'encashed' => 'উত্তোলনকৃত',
        'renewed' => 'নবায়নকৃত',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }

    public static function generateAccountNumber(int $branchId): string
    {
        $prefix = 'FDR' . str_pad($branchId, 3, '0', STR_PAD_LEFT) . date('Y');
        $last = static::where('account_number', 'like', $prefix . '%')->max('account_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    public static function generatePlanCode(): string
    {
        $prefix = 'FDR-PLAN-' . date('Y');
        $last = static::where('plan_code', 'like', $prefix . '%')->max('plan_code');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public static function resolveDurationMonths(string $tenure, ?int $customMonths = null): int
    {
        if ($tenure === 'custom') {
            return max(1, (int) $customMonths);
        }
        return self::TENURE_MONTHS[$tenure] ?? 12;
    }

    public static function calculateMaturityDate(Carbon $depositDate, int $months): Carbon
    {
        return $depositDate->copy()->addMonths($months);
    }

    public function getTenureLabelAttribute(): string
    {
        return self::TENURE_LABELS[$this->deposit_tenure] ?? $this->deposit_tenure;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
