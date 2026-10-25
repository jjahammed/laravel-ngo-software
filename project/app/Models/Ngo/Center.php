<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
    protected $fillable = [
        'branch_id', 'name', 'code', 'address',
        'field_officer_id', 'collection_day', 'collection_time', 'status',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function collectionSheets() { return $this->hasMany(CollectionSheet::class); }
    public function members() { return $this->hasMany(Member::class, 'center_id'); }
}
