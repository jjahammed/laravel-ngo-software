<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class CollectionSheet extends Model
{
    protected $fillable = [
        'center_id', 'branch_id', 'collection_date',
        'total_savings', 'total_loan_repayment', 'total_dps', 'grand_total',
        'field_officer_id', 'status', 'verified_by', 'verified_at',
    ];

    protected $casts = ['collection_date' => 'date', 'verified_at' => 'datetime'];

    public function center() { return $this->belongsTo(Center::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function entries() { return $this->hasMany(CollectionEntry::class); }
}
