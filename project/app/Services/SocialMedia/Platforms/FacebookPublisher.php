<?php

namespace App\Services\SocialMedia\Platforms;

use App\Services\SocialMedia\Contracts\SocialPlatformPublisher;
use App\Services\SocialMedia\SocialPostPayload;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookPublisher implements SocialPlatformPublisher
{
    public function platform(): string
    {
        return 'facebook';
    }

    public function isEnabled(): bool
    {
        return (bool) config('social_posting.platforms.facebook')
            && config('social_posting.facebook.page_id')
            && config('social_posting.facebook.access_token');
    }

    public function publish(SocialPostPayload $payload): array
    {
        if (!$this->isEnabled()) {
            return ['ok' => false, 'message' => 'Facebook posting is disabled or credentials missing.'];
        }

        $version = config('social_posting.facebook.graph_version', 'v21.0');
        $pageId = config('social_posting.facebook.page_id');
        $token = config('social_posting.facebook.access_token');
        $endpoint = "https://graph.facebook.com/{$version}/{$pageId}/feed";

        $body = [
            'message' => $payload->captionFor('facebook'),
            'link'    => $payload->urlWithSource('facebook'),
            'access_token' => $token,
        ];

        try {
            $response = Http::timeout(20)->asForm()->post($endpoint, $body);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Facebook post created.',
                    'response' => $response->json(),
                ];
            }

            Log::warning('Facebook publish failed', [
                'post_id' => $payload->postId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return [
                'ok' => false,
                'message' => 'Facebook API error: '.$response->body(),
                'response' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('Facebook publish exception', ['post_id' => $payload->postId, 'error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'Facebook exception: '.$e->getMessage()];
        }
    }
}
