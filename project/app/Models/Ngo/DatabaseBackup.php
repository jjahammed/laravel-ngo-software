<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class DatabaseBackup extends Model
{
    protected $fillable = [
        'filename', 'file_path', 'file_size', 'type', 'status', 'error_message', 'created_by',
    ];
}
