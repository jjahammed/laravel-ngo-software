<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use NotificationChannels\WebPush\HasPushSubscriptions;

class PushSubscriber extends Model
{
    use HasPushSubscriptions, Notifiable;

    protected $fillable = [
        'uuid',
    ];

    public static function findOrCreateByUuid(string $uuid): self
    {
        return static::firstOrCreate([
            'uuid' => $uuid,
        ]);
    }

    public static function createWithUuid(): self
    {
        return static::create([
            'uuid' => (string) Str::uuid(),
        ]);
    }
}
