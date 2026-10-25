<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class CollectionEntry extends Model
{
    protected $fillable = [
        'collection_sheet_id', 'member_id',
        'savings_amount', 'loan_repayment', 'dps_amount', 'penalty', 'total', 'remarks',
    ];

    public function sheet() { return $this->belongsTo(CollectionSheet::class, 'collection_sheet_id'); }
    public function member() { return $this->belongsTo(Member::class); }
}
