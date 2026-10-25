<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model
{
    protected $fillable = [
        'admin_id', 'title', 'message', 'type', 'icon', 'is_read', 'action_url', 'read_at',
    ];

    protected $casts = ['read_at' => 'datetime'];

    public function scopeUnread($query) { return $query->where('is_read', 0); }
    public function scopeForAdmin($query, int $adminId) {
        return $query->where(fn($q) => $q->whereNull('admin_id')->orWhere('admin_id', $adminId));
    }
}
