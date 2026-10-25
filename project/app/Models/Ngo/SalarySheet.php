<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SalarySheet extends Model
{
    protected $fillable = [
        'branch_id', 'month_year', 'total_payable', 'total_paid',
        'status', 'created_by', 'approved_by',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function items() { return $this->hasMany(SalarySheetItem::class); }
}
