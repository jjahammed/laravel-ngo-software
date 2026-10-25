<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_number', 'individual_number', 'member_id', 'customer_name', 'mobile_number',
        'branch_id', 'complaint_category', 'complaint_type', 'subject', 'description',
        'priority', 'complaint_date', 'assigned_officer_id',
        'expected_resolution_date', 'actual_resolution_date', 'resolution_details',
        'supporting_document', 'customer_feedback', 'customer_rating',
        'ticket_status', 'remarks',
    ];

    protected $casts = [
        'complaint_date' => 'date',
        'expected_resolution_date' => 'date',
        'actual_resolution_date' => 'date',
    ];

    public const PRIORITY_LABELS = [
        'low' => 'নিম্ন', 'medium' => 'মধ্যম', 'high' => 'উচ্চ', 'emergency' => 'জরুরি',
    ];

    public const STATUS_LABELS = [
        'open' => 'খোলা', 'pending' => 'অপেক্ষমাণ', 'under_investigation' => 'তদন্তাধীন',
        'in_progress' => 'চলমান', 'resolved' => 'সমাধান', 'closed' => 'বন্ধ', 'rejected' => 'প্রত্যাখ্যাত',
    ];

    public function member() { return $this->belongsTo(Member::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function assignedOfficer() { return $this->belongsTo(Employee::class, 'assigned_officer_id'); }

    public static function generateTicketNumber(): string
    {
        return 'TKT' . date('Y') . str_pad((static::count() + 1), 6, '0', STR_PAD_LEFT);
    }

    public static function generateIndividualNumber(): string
    {
        return str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}
