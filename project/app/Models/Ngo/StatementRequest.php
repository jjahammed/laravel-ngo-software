<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class StatementRequest extends Model
{
    protected $fillable = [
        'statement_number', 'member_id', 'branch_id', 'statement_type',
        'from_date', 'to_date', 'cost', 'status', 'remarks', 'processed_by',
    ];

    protected $casts = ['from_date' => 'date', 'to_date' => 'date'];

    public const TYPE_LABELS = [
        'savings' => 'সঞ্চয়', 'loan' => 'ঋণ', 'dps' => 'ডিপিএস', 'fdr' => 'এফডিআর', 'share' => 'শেয়ার',
    ];

    public const STATUS_LABELS = [
        'request' => 'অনুরোধ', 'received' => 'গ্রহণ', 'approved' => 'অনুমোদিত',
        'rejected' => 'প্রত্যাখ্যাত', 'cancelled' => 'বাতিল', 'complete' => 'সম্পন্ন',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }

    public static function generateNumber(): string
    {
        return 'STMT' . date('Y') . str_pad((static::count() + 1), 5, '0', STR_PAD_LEFT);
    }
}
