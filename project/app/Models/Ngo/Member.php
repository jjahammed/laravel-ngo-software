<?php

namespace App\Models\Ngo;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'branch_id', 'account_number', 'name', 'father_name', 'mother_name',
        'spouse_name', 'date_of_birth', 'gender', 'nid_number',
        'nid_photo_front', 'nid_photo_back', 'photo', 'address',
        'village', 'union_name', 'upazila', 'district', 'phone', 'phone2',
        'email', 'occupation', 'monthly_income', 'join_date',
        'kyc_status', 'kyc_verified_by', 'kyc_verified_at',
        'total_shares', 'share_amount', 'status', 'remarks',
        'password', 'login_enabled', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'kyc_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'login_enabled' => 'boolean',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function nominees() { return $this->hasMany(Nominee::class); }
    public function shareTransactions() { return $this->hasMany(ShareTransaction::class); }
    public function savingsAccounts() { return $this->hasMany(SavingsAccount::class); }
    public function savingsTransactions() { return $this->hasMany(SavingsTransaction::class); }
    public function dpsAccounts() { return $this->hasMany(DpsAccount::class); }
    public function fdrAccounts() { return $this->hasMany(FdrAccount::class); }
    public function loanApplications() { return $this->hasMany(LoanApplication::class); }
    public function loans() { return $this->hasMany(Loan::class); }

    public function scopeActive(Builder $query) { return $query->where('status', 'active'); }
    public function scopeOfBranch(Builder $query, int $branchId) { return $query->where('branch_id', $branchId); }

    public static function generateAccountNumber(int $branchId): string
    {
        $prefix = 'M' . str_pad($branchId, 3, '0', STR_PAD_LEFT);
        $last = static::where('account_number', 'like', $prefix . '%')->max('account_number');
        $seq = $last ? (intval(substr($last, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($seq, 6, '0', STR_PAD_LEFT);
    }

    public function getTotalSavingsAttribute(): float
    {
        return (float) $this->savingsAccounts()->sum('balance');
    }

    public function getTotalLoanOutstandingAttribute(): float
    {
        return (float) $this->loans()->where('status', 'active')->sum('outstanding');
    }
}
