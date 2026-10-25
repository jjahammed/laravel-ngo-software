<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'admin_id', 'action', 'module', 'description', 'ip_address', 'old_values', 'new_values',
    ];

    public function admin() { return $this->belongsTo(\App\Models\Admin::class); }

    public static function log(string $action, string $module, ?string $description = null): void
    {
        try {
            static::create([
                'admin_id' => auth('admin')->id(),
                'action' => $action,
                'module' => $module,
                'description' => $description,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable) {}
    }
}
