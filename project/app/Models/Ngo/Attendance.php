<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    protected $fillable = [
        'attendance_code', 'employee_id', 'attendance_date', 'attendance_type', 'status',
        'check_in', 'check_out', 'late_minutes', 'working_hours',
        'leave_type', 'approved_leave_by', 'location_verified',
        'biometric_verification', 'fingerprint_verification', 'face_verification', 'gps_verification',
        'ip_address', 'device_name', 'selfie', 'remarks', 'marked_by',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'biometric_verification' => 'boolean',
        'fingerprint_verification' => 'boolean',
        'face_verification' => 'boolean',
        'gps_verification' => 'boolean',
    ];

    public const STATUS_LABELS = [
        'present' => 'উপস্থিত', 'absent' => 'অনুপস্থিত', 'late' => 'দেরি',
        'leave' => 'ছুটি', 'half_day' => 'অর্ধ দিবস', 'holiday' => 'ছুটির দিন', 'weekend' => 'সাপ্তাহিক ছুটি',
    ];

    public const TYPE_LABELS = [
        'office' => 'অফিস', 'field_duty' => 'মাঠ দায়িত্ব', 'remote' => 'রিমোট',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }

    public static function generateCode(): string
    {
        return 'ATT' . date('Ymd') . str_pad((static::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function calcWorkingHours(?string $checkIn, ?string $checkOut): float
    {
        if (!$checkIn || !$checkOut) return 0;
        $in = \Carbon\Carbon::parse($checkIn);
        $out = \Carbon\Carbon::parse($checkOut);
        return max(0, round($in->diffInMinutes($out) / 60, 2));
    }
}
