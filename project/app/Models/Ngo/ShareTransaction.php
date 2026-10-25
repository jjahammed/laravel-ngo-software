<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class ShareTransaction extends Model
{
    protected $fillable = [
        'member_id', 'branch_id', 'type', 'shares',
        'amount_per_share', 'total_amount', 'voucher_number',
        'transaction_date', 'created_by', 'remarks',
    ];

    protected $casts = ['transaction_date' => 'date'];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
}
