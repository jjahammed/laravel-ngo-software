<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name', 'code', 'address', 'phone', 'email',
        'manager_name', 'max_loan_limit', 'max_savings_limit', 'status',
    ];

    public function members() { return $this->hasMany(Member::class); }
    public function centers() { return $this->hasMany(Center::class); }
    public function savingsAccounts() { return $this->hasMany(SavingsAccount::class); }
    public function loans() { return $this->hasMany(Loan::class); }

    public function isActive(): bool { return $this->status === 'active'; }

    public function getTotalSavingsAttribute()
    {
        return $this->savingsAccounts()->sum('balance');
    }

    public function getTotalLoanOutstandingAttribute()
    {
        return $this->loans()->where('status', 'active')->sum('outstanding');
    }
}
