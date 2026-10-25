<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class DpsInstallment extends Model
{
    protected $fillable = [
        'dps_account_id', 'member_id', 'installment_no',
        'due_date', 'paid_date', 'amount', 'fine', 'status',
        'voucher_number', 'collected_by', 'created_by',
    ];

    protected $casts = ['due_date' => 'date', 'paid_date' => 'date'];

    public function dpsAccount() { return $this->belongsTo(DpsAccount::class); }
    public function member() { return $this->belongsTo(Member::class); }
}
