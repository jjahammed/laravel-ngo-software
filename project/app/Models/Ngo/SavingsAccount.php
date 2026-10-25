<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SavingsAccount extends Model
{
    protected $fillable = [
        'member_id', 'branch_id', 'scheme_id', 'account_number',
        'balance', 'interest_rate', 'open_date', 'status', 'close_date', 'remarks',
    ];

    protected $casts = ['open_date' => 'date', 'close_date' => 'date'];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheme() { return $this->belongsTo(Scheme::class); }
    public function transactions() { return $this->hasMany(SavingsTransaction::class); }

    public static function generateAccountNumber(int $branchId): string
    {
        $prefix = 'S' . str_pad($branchId, 3, '0', STR_PAD_LEFT);
        $last = static::where('account_number', 'like', $prefix . '%')->max('account_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 6, '0', STR_PAD_LEFT);
    }
}
