<?php

namespace App\Services;

use App\Jobs\SendPostPublishedWebPush;
use App\Models\Post;
use App\Models\PushSubscriber;
use App\Notifications\NewPostPublishedNotification;
use App\Services\WebPushSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class WebPushNotificationService
{
    public static function isEnabled(): bool
    {
        WebPushSettings::apply();

        if (! config('webpush.enabled')) {
            return false;
        }

        $publicKey = config('webpush.vapid.public_key');
        $privateKey = config('webpush.vapid.private_key');

        return ! empty($publicKey) && ! empty($privateKey);
    }

    public static function isPublishedPost(Post $post): bool
    {
        $status = $post->status;

        $isPublished = in_array($status, [true, 1, '1', 'true'], true)
            || (is_string($status) && strtolower(trim($status)) === 'true')
            || (is_numeric($status) && (int) $status === 1);

        if (! $isPublished) {
            return false;
        }

        if ((int) $post->is_pending === 1) {
            return false;
        }

        if ((int) $post->schedule_post === 1) {
            return false;
        }

        return true;
    }

    public static function shouldNotifyForPost(Post $post): bool
    {
        return self::isEnabled() && self::isPublishedPost($post);
    }

    public static function dispatchForPost(Post $post): void
    {
        if (! self::shouldNotifyForPost($post)) {
            return;
        }

        if (app()->runningInConsole() || config('queue.default', 'sync') === 'sync') {
            self::notifyPublishedPost($post);

            return;
        }

        SendPostPublishedWebPush::dispatch($post->id);
    }

    public static function notifyPublishedPost(Post $post): void
    {
        if (! self::shouldNotifyForPost($post)) {
            return;
        }

        $subscribers = PushSubscriber::query()
            ->whereHas('pushSubscriptions')
            ->get();

        if ($subscribers->isEmpty()) {
            Log::info('Web push skipped: no active subscribers', ['post_id' => $post->id]);

            return;
        }

        try {
            Notification::sendNow($subscribers, new NewPostPublishedNotification($post));

            Log::info('Web push sent', [
                'post_id' => $post->id,
                'subscribers' => $subscribers->count(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Web push notification failed', [
                'post_id' => $post->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
