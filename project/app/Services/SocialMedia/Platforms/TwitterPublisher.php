<?php

namespace App\Services\SocialMedia\Platforms;

use App\Services\SocialMedia\Contracts\SocialPlatformPublisher;
use App\Services\SocialMedia\SocialPostPayload;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwitterPublisher implements SocialPlatformPublisher
{
    public function platform(): string
    {
        return 'twitter';
    }

    public function isEnabled(): bool
    {
        return (bool) config('social_posting.platforms.twitter')
            && config('social_posting.twitter.bearer_token');
    }

    public function publish(SocialPostPayload $payload): array
    {
        if (!$this->isEnabled()) {
            return ['ok' => false, 'message' => 'Twitter/X posting is disabled or bearer token missing.'];
        }

        $version = config('social_posting.twitter.api_version', '2');
        $endpoint = "https://api.twitter.com/{$version}/tweets";
        $token = config('social_posting.twitter.bearer_token');

        $body = [
            'text' => $payload->tweetText(),
        ];

        try {
            $response = Http::timeout(20)
                ->withToken($token)
                ->acceptJson()
                ->post($endpoint, $body);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Twitter/X post created.',
                    'response' => $response->json(),
                ];
            }

            Log::warning('Twitter publish failed', [
                'post_id' => $payload->postId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return [
                'ok' => false,
                'message' => 'Twitter API error: '.$response->body(),
                'response' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('Twitter publish exception', ['post_id' => $payload->postId, 'error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'Twitter exception: '.$e->getMessage()];
        }
    }
}
