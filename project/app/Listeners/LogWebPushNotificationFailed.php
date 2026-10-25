<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use NotificationChannels\WebPush\Events\NotificationFailed;

class LogWebPushNotificationFailed
{
    public function handle(NotificationFailed $event): void
    {
        Log::warning('Web push delivery failed', [
            'endpoint' => $event->report->getEndpoint(),
            'reason' => $event->report->getReason(),
            'expired' => $event->report->isSubscriptionExpired(),
        ]);
    }
}
