<?php

namespace App\Services;

use App\Models\GeneralSettings;
use App\Models\PushSubscriber;
use Minishlink\WebPush\VAPID;

class WebPushSettings
{
    public static function defaults(): array
    {
        return [
            'enabled' => false,
            'vapid_public_key' => '',
            'vapid_private_key' => '',
            'vapid_subject' => '',
            'notification_title' => 'নতুন নিউজ',
        ];
    }

    public static function fromEnv(): array
    {
        $enabled = env('WEBPUSH_ENABLED');

        return [
            'enabled' => ($enabled !== null && $enabled !== '')
                ? filter_var($enabled, FILTER_VALIDATE_BOOLEAN)
                : null,
            'vapid_public_key' => trim((string) env('VAPID_PUBLIC_KEY', '')),
            'vapid_private_key' => trim((string) env('VAPID_PRIVATE_KEY', '')),
            'vapid_subject' => trim((string) env('VAPID_SUBJECT', '')),
        ];
    }

    public static function stored(): array
    {
        $raw = GeneralSettings::find(1)?->webpush_settings;

        return is_array($raw) ? $raw : [];
    }

    public static function resolve(): array
    {
        $base = self::defaults();
        $env = self::fromEnv();
        $db = self::stored();

        $merged = array_replace_recursive($base, $db);

        foreach (['vapid_public_key', 'vapid_private_key', 'vapid_subject'] as $key) {
            if (empty($merged[$key]) && ! empty($env[$key])) {
                $merged[$key] = $env[$key];
            }
        }

        if (! array_key_exists('enabled', $db) || $db['enabled'] === null || $db['enabled'] === '') {
            if ($env['enabled'] !== null) {
                $merged['enabled'] = (bool) $env['enabled'];
            } elseif (! empty($merged['vapid_public_key']) && ! empty($merged['vapid_private_key'])) {
                $merged['enabled'] = true;
            }
        }

        if (empty($merged['vapid_subject'])) {
            $merged['vapid_subject'] = self::siteBaseUrl();
        }

        return $merged;
    }

    public static function siteBaseUrl(): string
    {
        $url = rtrim((string) config('app.url', 'http://localhost'), '/');

        if (preg_match('#^https://(localhost|127\.0\.0\.1)(:\d+)?$#i', $url)) {
            $url = preg_replace('#^https:#', 'http:', $url);
        }

        return $url;
    }

    public static function apply(): void
    {
        $settings = self::resolve();

        config([
            'webpush.enabled' => (bool) ($settings['enabled'] ?? false),
            'webpush.vapid' => array_merge(config('webpush.vapid', []), [
                'subject' => $settings['vapid_subject'] ?: self::siteBaseUrl(),
                'public_key' => $settings['vapid_public_key'] ?? '',
                'private_key' => $settings['vapid_private_key'] ?? '',
            ]),
            'webpush.notification_title' => $settings['notification_title'] ?? self::defaults()['notification_title'],
        ]);
    }

    public static function save(array $input): void
    {
        $current = self::stored();
        $merged = array_replace_recursive(self::defaults(), $current, $input);

        $newPrivateKey = trim((string) ($input['vapid_private_key'] ?? ''));
        if ($newPrivateKey === '' && ! empty($current['vapid_private_key'])) {
            $merged['vapid_private_key'] = $current['vapid_private_key'];
        }

        GeneralSettings::where('id', 1)->update([
            'webpush_settings' => $merged,
        ]);
    }

    public static function generateAndSaveVapidKeys(): array
    {
        $keys = VAPID::createVapidKeys();
        $current = self::stored();

        $payload = array_replace_recursive(self::defaults(), $current, [
            'vapid_public_key' => $keys['publicKey'],
            'vapid_private_key' => $keys['privateKey'],
            'enabled' => true,
        ]);

        if (empty($payload['vapid_subject'])) {
            $payload['vapid_subject'] = (string) config('app.url', 'mailto:admin@example.com');
        }

        GeneralSettings::where('id', 1)->update([
            'webpush_settings' => $payload,
        ]);

        return $keys;
    }

    public static function subscriberStats(): array
    {
        return [
            'total' => (int) PushSubscriber::query()->count(),
            'active' => (int) PushSubscriber::query()->whereHas('pushSubscriptions')->count(),
        ];
    }

    public static function maskSecret(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (strlen($value) <= 8) {
            return str_repeat('•', strlen($value));
        }

        return substr($value, 0, 4).str_repeat('•', max(4, strlen($value) - 8)).substr($value, -4);
    }
}
