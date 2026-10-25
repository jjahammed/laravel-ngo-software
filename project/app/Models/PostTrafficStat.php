<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostTrafficStat extends Model
{
    protected $fillable = [
        'post_id',
        'source',
        'visits',
    ];

    protected $casts = [
        'visits' => 'integer',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
