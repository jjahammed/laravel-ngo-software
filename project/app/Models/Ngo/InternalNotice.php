<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class InternalNotice extends Model
{
    protected $fillable = [
        'notice_number', 'individual_number', 'title', 'notice_type', 'branch_notice',
        'description', 'notice_date', 'effective_date', 'expiry_date',
        'applicable_branch_id', 'applicable_department', 'applicable_employees',
        'attachment', 'published_by', 'approval_by', 'notice_status', 'remarks',
    ];

    protected $casts = [
        'notice_date' => 'date', 'effective_date' => 'date', 'expiry_date' => 'date',
        'branch_notice' => 'boolean',
    ];

    public const TYPE_LABELS = [
        'general' => 'সাধারণ', 'holiday' => 'ছুটি', 'meeting' => 'মিটিং', 'training' => 'প্রশিক্ষণ',
        'emergency' => 'জরুরি', 'policy' => 'নীতিমালা', 'circular' => 'সার্কুলার', 'department_notice' => 'বিভাগীয়',
    ];

    public const STATUS_LABELS = [
        'draft' => 'খসড়া', 'published' => 'প্রকাশিত', 'expired' => 'মেয়াদোত্তীর্ণ', 'cancelled' => 'বাতিল',
    ];

    public function branch() { return $this->belongsTo(Branch::class, 'applicable_branch_id'); }

    public static function generateNoticeNumber(): string
    {
        return 'NTC' . date('Y') . str_pad((static::count() + 1), 5, '0', STR_PAD_LEFT);
    }

    public static function generateIndividualNumber(): string
    {
        return str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}
