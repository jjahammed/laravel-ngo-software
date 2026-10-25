<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'branch_id', 'type', 'voucher_number', 'voucher_date',
        'total_amount', 'narration', 'status', 'created_by', 'approved_by', 'approved_at',
    ];

    protected $casts = ['voucher_date' => 'date', 'approved_at' => 'datetime'];

    public function items() { return $this->hasMany(VoucherItem::class); }
    public function branch() { return $this->belongsTo(Branch::class); }

    public static function generateNumber(string $type): string
    {
        $prefix = strtoupper(substr($type, 0, 2)) . date('Ym');
        $last = static::where('voucher_number', 'like', $prefix . '%')->max('voucher_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
