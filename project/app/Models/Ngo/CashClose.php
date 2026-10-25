<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class CashClose extends Model
{
    protected $fillable = [
        'cash_close_number', 'branch_id', 'closing_date',
        'opening_cash_balance', 'total_cash_received', 'total_cash_payment',
        'total_cash_collection', 'total_cash_deposit', 'total_cash_withdrawal',
        'total_expenses', 'total_income', 'expected_closing_balance',
        'physical_cash_count', 'cash_difference', 'difference_reason',
        'closed_by', 'verified_by', 'approval_status', 'closing_time', 'remarks',
    ];

    protected $casts = ['closing_date' => 'date'];

    public const APPROVAL_LABELS = [
        'pending' => 'অপেক্ষমাণ', 'approved' => 'অনুমোদিত', 'rejected' => 'প্রত্যাখ্যাত',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }

    public static function generateNumber(): string
    {
        return 'CC' . date('Ymd') . str_pad((static::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
    }

    public function calculateExpectedClosing(): float
    {
        return $this->opening_cash_balance
            + $this->total_cash_received + $this->total_cash_collection + $this->total_income
            - $this->total_cash_payment - $this->total_cash_deposit - $this->total_cash_withdrawal - $this->total_expenses;
    }
}
