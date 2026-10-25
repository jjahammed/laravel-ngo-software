<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    protected $fillable = [
        'admin_id', 'user_name', 'ip_address', 'device_name', 'browser',
        'status', 'login_at', 'logout_at',
    ];

    protected $casts = ['login_at' => 'datetime', 'logout_at' => 'datetime'];

    public static function logLogin($admin, string $status = 'success'): void
    {
        static::create([
            'admin_id' => $admin->id ?? null,
            'user_name' => $admin->name ?? null,
            'ip_address' => request()->ip(),
            'device_name' => request()->header('User-Agent'),
            'browser' => request()->header('User-Agent'),
            'status' => $status,
            'login_at' => now(),
        ]);
    }
}
