<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class EmployeeTask extends Model
{
    protected $fillable = [
        'task_number', 'employee_id', 'assigned_by', 'title', 'description',
        'task_priority', 'task_start_date', 'task_end_date', 'completion_date',
        'task_status', 'remarks',
    ];

    protected $casts = [
        'task_start_date' => 'date', 'task_end_date' => 'date', 'completion_date' => 'date',
    ];

    public const PRIORITY_LABELS = [
        'low' => 'নিম্ন', 'medium' => 'মধ্যম', 'high' => 'উচ্চ', 'urgent' => 'জরুরি',
    ];

    public const STATUS_LABELS = [
        'pending' => 'অপেক্ষমাণ', 'in_progress' => 'চলমান', 'completed' => 'সম্পন্ন', 'cancelled' => 'বাতিল',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }

    public static function generateTaskNumber(): string
    {
        return 'TSK' . date('Y') . str_pad((static::count() + 1), 5, '0', STR_PAD_LEFT);
    }
}
