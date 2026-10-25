<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable = [
        'message_number', 'member_id', 'customer_name', 'phone', 'message', 'type',
        'status', 'provider_response', 'gateway_response', 'sent_by', 'remarks',
    ];

    public const TYPE_LABELS = [
        'deposit' => 'জমা', 'withdrawal' => 'উত্তোলন', 'loan_disbursement' => 'ঋণ বিতরণ',
        'installment_reminder' => 'কিস্তি অনুস্মারক', 'installment_paid' => 'কিস্তি পরিশোধ', 'general' => 'সাধারণ', 'otp' => 'OTP',
    ];

    public const STATUS_LABELS = ['sent' => 'প্রেরিত', 'failed' => 'ব্যর্থ', 'pending' => 'অপেক্ষমাণ'];

    public function member() { return $this->belongsTo(Member::class); }

    public static function generateMessageNumber(): string
    {
        return 'SMS' . date('Ymd') . str_pad((static::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
