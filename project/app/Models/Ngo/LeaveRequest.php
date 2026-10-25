<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'application_number', 'employee_id', 'leave_type', 'from_date', 'to_date', 'total_days',
        'reason', 'applied_date', 'status', 'approved_by', 'approved_at', 'approval_date', 'remarks',
    ];

    protected $casts = [
        'from_date' => 'date', 'to_date' => 'date',
        'applied_date' => 'date', 'approval_date' => 'date', 'approved_at' => 'datetime',
    ];

    public const TYPE_LABELS = [
        'casual' => 'নৈমিত্তিক', 'sick' => 'অসুস্থ', 'annual' => 'বার্ষিক',
        'maternity' => 'মাতৃত্ব', 'paternity' => 'পিতৃত্ব', 'without_pay' => 'বেতনবিহীন', 'other' => 'অন্যান্য',
    ];

    public const STATUS_LABELS = [
        'pending' => 'অপেক্ষমাণ', 'approved' => 'অনুমোদিত', 'rejected' => 'প্রত্যাখ্যাত', 'cancelled' => 'বাতিল',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }

    public static function generateApplicationNumber(): string
    {
        return 'LV' . date('Ym') . str_pad((static::whereMonth('created_at', now()->month)->count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
