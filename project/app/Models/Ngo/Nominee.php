<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    protected $fillable = [
        'member_id', 'name', 'relation', 'date_of_birth',
        'nid_number', 'phone', 'address', 'photo', 'share_percent',
    ];

    protected $casts = ['date_of_birth' => 'date'];

    public function member() { return $this->belongsTo(Member::class); }
}
