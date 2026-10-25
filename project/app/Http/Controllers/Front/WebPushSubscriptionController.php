<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\PushSubscriber;
use App\Services\WebPushNotificationService;
use App\Services\WebPushSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebPushSubscriptionController extends Controller
{
    public function config(): JsonResponse
    {
        WebPushSettings::apply();

        return response()->json([
            'enabled' => WebPushNotificationService::isEnabled(),
            'vapid_public_key' => config('webpush.vapid.public_key'),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        if (! WebPushNotificationService::isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Web push is not configured.',
            ], 503);
        }

        $validated = $request->validate([
            'subscriber_uuid' => ['nullable', 'uuid'],
        ]);

        $uuid = $validated['subscriber_uuid'] ?? (string) Str::uuid();
        $subscriber = PushSubscriber::findOrCreateByUuid($uuid);

        return response()->json([
            'success' => true,
            'subscriber_uuid' => $subscriber->uuid,
        ]);
    }

    public function subscribe(Request $request): JsonResponse
    {
        if (! WebPushNotificationService::isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Web push is not configured.',
            ], 503);
        }

        $validated = $request->validate([
            'subscriber_uuid' => ['required', 'uuid'],
            'endpoint' => ['required', 'string', 'max:500'],
            'keys' => ['required', 'array'],
            'keys.auth' => ['required', 'string'],
            'keys.p256dh' => ['required', 'string'],
            'contentEncoding' => ['nullable', 'string'],
        ]);

        $subscriber = PushSubscriber::findOrCreateByUuid($validated['subscriber_uuid']);

        $subscriber->updatePushSubscription(
            $validated['endpoint'],
            $validated['keys']['p256dh'],
            $validated['keys']['auth'],
            $validated['contentEncoding'] ?? 'aesgcm'
        );

        return response()->json([
            'success' => true,
            'message' => 'Subscribed successfully.',
        ]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subscriber_uuid' => ['required', 'uuid'],
            'endpoint' => ['required', 'string', 'max:500'],
        ]);

        $subscriber = PushSubscriber::query()
            ->where('uuid', $validated['subscriber_uuid'])
            ->first();

        if ($subscriber) {
            $subscriber->deletePushSubscription($validated['endpoint']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Unsubscribed successfully.',
        ]);
    }
}
