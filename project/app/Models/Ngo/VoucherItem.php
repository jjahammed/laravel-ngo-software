<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class VoucherItem extends Model
{
    protected $fillable = ['voucher_id', 'account_head_id', 'debit', 'credit', 'narration'];

    public function voucher() { return $this->belongsTo(Voucher::class); }
    public function accountHead() { return $this->belongsTo(AccountHead::class); }
}
