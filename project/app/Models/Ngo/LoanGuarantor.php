<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoanGuarantor extends Model
{
    protected $fillable = [
        'loan_application_id', 'guarantor_member_id', 'name',
        'nid_number', 'phone', 'address', 'relation', 'photo', 'nid_photo_front',
    ];

    public function application() { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function guarantorMember() { return $this->belongsTo(Member::class, 'guarantor_member_id'); }
}
