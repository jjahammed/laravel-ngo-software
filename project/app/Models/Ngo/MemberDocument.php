<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class MemberDocument extends Model
{
    protected $fillable = [
        'document_number', 'member_id', 'branch_id', 'document_type',
        'file_path', 'status', 'verified_by', 'verified_date', 'courier_ref', 'remarks',
    ];

    protected $casts = ['verified_date' => 'date'];

    public const STATUS_LABELS = [
        'pending' => 'অপেক্ষমাণ', 'verified' => 'যাচাইকৃত', 'rejected' => 'প্রত্যাখ্যাত',
        'archived' => 'আর্কাইভ', 'returned' => 'ফেরত', 'transferred' => 'স্থানান্তরিত',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }

    public static function generateNumber(): string
    {
        return 'DOC' . date('Y') . str_pad((static::count() + 1), 5, '0', STR_PAD_LEFT);
    }
}
