<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $fillable = [
        'message_number', 'member_id', 'customer_name', 'email_address',
        'subject', 'email_content', 'sent_date', 'delivery_status', 'sent_by', 'remarks',
    ];

    protected $casts = ['sent_date' => 'datetime'];

    public const STATUS_LABELS = [
        'sent' => 'প্রেরিত', 'failed' => 'ব্যর্থ', 'pending' => 'অপেক্ষমাণ', 'delivered' => 'ডেলিভার্ড',
    ];

    public function member() { return $this->belongsTo(Member::class); }

    public static function generateMessageNumber(): string
    {
        return 'EML' . date('Ymd') . str_pad((static::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
