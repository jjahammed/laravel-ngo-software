<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class EmployeeLocationTracking extends Model
{
    protected $fillable = [
        'location_code', 'employee_id', 'branch_id', 'tracking_date',
        'check_in_time', 'check_out_time', 'latitude', 'longitude', 'gps_accuracy',
        'location_address', 'travel_distance', 'travel_duration',
        'device_name', 'imei_number', 'internet_status',
        'check_in_selfie', 'check_out_selfie',
        'location_verification_status', 'live_tracking_status',
        'battery_percentage', 'remarks',
    ];

    protected $casts = ['tracking_date' => 'date'];

    public const VERIFY_LABELS = ['verified' => 'যাচাইকৃত', 'unverified' => 'অযাচাইকৃত'];
    public const TRACKING_LABELS = ['active' => 'সক্রিয়', 'inactive' => 'নিষ্ক্রিয়'];
    public const INTERNET_LABELS = ['online' => 'অনলাইন', 'offline' => 'অফলাইন'];

    public function employee() { return $this->belongsTo(Employee::class); }
    public function branch() { return $this->belongsTo(Branch::class); }

    public static function generateCode(): string
    {
        return 'LOC' . date('Ymd') . str_pad((static::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
