<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class FundTransfer extends Model
{
    protected $fillable = [
        'from_branch_id', 'to_branch_id', 'amount', 'transfer_date',
        'reference_number', 'purpose', 'status', 'created_by', 'approved_by',
    ];

    protected $casts = ['transfer_date' => 'date'];

    public function fromBranch() { return $this->belongsTo(Branch::class, 'from_branch_id'); }
    public function toBranch() { return $this->belongsTo(Branch::class, 'to_branch_id'); }
}
