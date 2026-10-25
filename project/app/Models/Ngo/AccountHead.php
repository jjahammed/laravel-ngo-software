<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class AccountHead extends Model
{
    protected $fillable = [
        'parent_id', 'type', 'code', 'name', 'level', 'is_system', 'status',
    ];

    public function parent() { return $this->belongsTo(AccountHead::class, 'parent_id'); }
    public function children() { return $this->hasMany(AccountHead::class, 'parent_id'); }
    public function voucherItems() { return $this->hasMany(VoucherItem::class); }

    public function scopeActive($query) { return $query->where('status', 'active'); }
    public function scopeOfType($query, string $type) { return $query->where('type', $type); }

    public function getBalanceAttribute(): float
    {
        $debits = $this->voucherItems()->whereHas('voucher', fn($q) => $q->where('status', 'posted'))->sum('debit');
        $credits = $this->voucherItems()->whereHas('voucher', fn($q) => $q->where('status', 'posted'))->sum('credit');
        return in_array($this->type, ['asset', 'expense']) ? ($debits - $credits) : ($credits - $debits);
    }
}
