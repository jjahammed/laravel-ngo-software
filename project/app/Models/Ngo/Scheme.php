<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    protected $fillable = [
        'type', 'name', 'code', 'interest_rate', 'interest_method',
        'duration_months', 'min_amount', 'max_amount',
        'processing_fee_percent', 'late_fee_percent', 'description', 'status',
    ];

    public function scopeActive($query) { return $query->where('status', 'active'); }
    public function scopeOfType($query, string $type) { return $query->where('type', $type); }

    public function loans() { return $this->hasMany(Loan::class); }
    public function dpsAccounts() { return $this->hasMany(DpsAccount::class); }
    public function fdrAccounts() { return $this->hasMany(FdrAccount::class); }
}
