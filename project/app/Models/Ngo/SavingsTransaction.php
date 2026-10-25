<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SavingsTransaction extends Model
{
    protected $fillable = [
        'savings_account_id', 'member_id', 'branch_id', 'type',
        'amount', 'balance_after', 'voucher_number', 'transaction_date',
        'collected_by', 'created_by', 'remarks',
    ];

    protected $casts = ['transaction_date' => 'date'];

    public function savingsAccount() { return $this->belongsTo(SavingsAccount::class); }
    public function member() { return $this->belongsTo(Member::class); }
}
