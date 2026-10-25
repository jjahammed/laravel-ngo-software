<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use NotificationChannels\WebPush\Events\NotificationSent;

class LogWebPushNotificationSent
{
    public function handle(NotificationSent $event): void
    {
        Log::info('Web push delivered', [
            'endpoint' => $event->report->getEndpoint(),
        ]);
    }
}
