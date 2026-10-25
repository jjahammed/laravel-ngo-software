<?php

namespace App\Services\SocialMedia;

use App\Models\GeneralSettings;

class SocialPostingSettings
{
    public static function defaults(): array
    {
        return [
            'enabled' => false,
            'platforms' => [
                'facebook'  => false,
                'instagram' => false,
                'linkedin'  => false,
                'twitter'   => false,
            ],
            'facebook' => [
                'page_id'       => '',
                'access_token'  => '',
                'graph_version' => 'v21.0',
            ],
            'instagram' => [
                'business_account_id' => '',
                'access_token'      => '',
                'graph_version'     => 'v21.0',
            ],
            'linkedin' => [
                'access_token'    => '',
                'organization_id' => '',
                'api_version'     => '202405',
            ],
            'twitter' => [
                'bearer_token'        => '',
                'api_key'             => '',
                'api_secret'          => '',
                'access_token'        => '',
                'access_token_secret' => '',
                'api_version'         => '2',
            ],
            'queue' => 'default',
        ];
    }

    public static function fromEnv(): array
    {
        return [
            'enabled' => filter_var(env('SOCIAL_POSTING_ENABLED', false), FILTER_VALIDATE_BOOL),
            'platforms' => [
                'facebook'  => filter_var(env('SOCIAL_POST_FACEBOOK', false), FILTER_VALIDATE_BOOL),
                'instagram' => filter_var(env('SOCIAL_POST_INSTAGRAM', false), FILTER_VALIDATE_BOOL),
                'linkedin'  => filter_var(env('SOCIAL_POST_LINKEDIN', false), FILTER_VALIDATE_BOOL),
                'twitter'   => filter_var(env('SOCIAL_POST_TWITTER', false), FILTER_VALIDATE_BOOL),
            ],
            'facebook' => [
                'page_id'       => (string) env('FACEBOOK_PAGE_ID', ''),
                'access_token'  => (string) env('FACEBOOK_PAGE_ACCESS_TOKEN', ''),
                'graph_version' => (string) env('FACEBOOK_GRAPH_VERSION', 'v21.0'),
            ],
            'instagram' => [
                'business_account_id' => (string) env('INSTAGRAM_BUSINESS_ACCOUNT_ID', ''),
                'access_token'      => (string) env('INSTAGRAM_ACCESS_TOKEN', ''),
                'graph_version'     => (string) env('FACEBOOK_GRAPH_VERSION', 'v21.0'),
            ],
            'linkedin' => [
                'access_token'      => (string) env('LINKEDIN_ACCESS_TOKEN', ''),
                'organization_id'   => (string) env('LINKEDIN_ORGANIZATION_ID', ''),
                'api_version'       => (string) env('LINKEDIN_API_VERSION', '202405'),
            ],
            'twitter' => [
                'bearer_token'        => (string) env('TWITTER_BEARER_TOKEN', ''),
                'api_key'             => (string) env('TWITTER_API_KEY', ''),
                'api_secret'          => (string) env('TWITTER_API_SECRET', ''),
                'access_token'        => (string) env('TWITTER_ACCESS_TOKEN', ''),
                'access_token_secret' => (string) env('TWITTER_ACCESS_TOKEN_SECRET', ''),
                'api_version'         => (string) env('TWITTER_API_VERSION', '2'),
            ],
            'queue' => (string) env('SOCIAL_POSTING_QUEUE', 'default'),
        ];
    }

    public static function stored(): array
    {
        $raw = GeneralSettings::find(1)?->social_posting_settings;

        return is_array($raw) ? $raw : [];
    }

    public static function resolve(): array
    {
        $base = self::defaults();
        $env = self::fromEnv();
        $db = self::stored();

        $merged = array_replace_recursive($base, $env, $db);

        foreach (['facebook', 'instagram', 'linkedin', 'twitter'] as $platform) {
            foreach (['access_token', 'bearer_token', 'api_secret', 'access_token_secret'] as $secretKey) {
                if (isset($merged[$platform][$secretKey]) && $merged[$platform][$secretKey] === '') {
                    $fromDb = $db[$platform][$secretKey] ?? null;
                    if ($fromDb) {
                        $merged[$platform][$secretKey] = $fromDb;
                    } elseif (!empty($env[$platform][$secretKey])) {
                        $merged[$platform][$secretKey] = $env[$platform][$secretKey];
                    }
                }
            }
        }

        return $merged;
    }

    public static function apply(): void
    {
        $settings = self::resolve();

        config([
            'social_posting.enabled' => (bool) ($settings['enabled'] ?? false),
            'social_posting.platforms' => $settings['platforms'] ?? [],
            'social_posting.facebook' => $settings['facebook'] ?? [],
            'social_posting.instagram' => $settings['instagram'] ?? [],
            'social_posting.linkedin' => $settings['linkedin'] ?? [],
            'social_posting.twitter' => $settings['twitter'] ?? [],
            'social_posting.queue' => $settings['queue'] ?? 'default',
        ]);
    }

    public static function save(array $input): void
    {
        $current = self::stored();
        $merged = array_replace_recursive(self::defaults(), $current, $input);

        $secretFields = [
            'facebook'  => ['access_token'],
            'instagram' => ['access_token'],
            'linkedin'  => ['access_token'],
            'twitter'   => ['bearer_token', 'api_secret', 'access_token_secret'],
        ];

        foreach ($secretFields as $platform => $keys) {
            foreach ($keys as $key) {
                $newValue = trim((string) ($input[$platform][$key] ?? ''));
                if ($newValue === '' && !empty($current[$platform][$key])) {
                    $merged[$platform][$key] = $current[$platform][$key];
                }
            }
        }

        GeneralSettings::where('id', 1)->update([
            'social_posting_settings' => $merged,
        ]);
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
