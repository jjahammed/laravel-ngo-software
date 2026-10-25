<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'branch_id', 'bank_name', 'branch_name', 'account_number', 'account_name',
        'account_type', 'opening_balance', 'current_balance',
        'routing_number', 'swift_code', 'checkbook_leaves', 'status',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }
}
