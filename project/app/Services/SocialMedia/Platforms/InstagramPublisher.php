<?php

namespace App\Services\SocialMedia\Platforms;

use App\Services\SocialMedia\Contracts\SocialPlatformPublisher;
use App\Services\SocialMedia\SocialPostPayload;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InstagramPublisher implements SocialPlatformPublisher
{
    public function platform(): string
    {
        return 'instagram';
    }

    public function isEnabled(): bool
    {
        return (bool) config('social_posting.platforms.instagram')
            && config('social_posting.instagram.business_account_id')
            && config('social_posting.instagram.access_token');
    }

    public function publish(SocialPostPayload $payload): array
    {
        if (!$this->isEnabled()) {
            return ['ok' => false, 'message' => 'Instagram posting is disabled or credentials missing.'];
        }

        if (!$payload->imageUrl) {
            return ['ok' => false, 'message' => 'Instagram requires a public image URL for the news post.'];
        }

        $version = config('social_posting.instagram.graph_version', 'v21.0');
        $igUserId = config('social_posting.instagram.business_account_id');
        $token = config('social_posting.instagram.access_token');
        $base = "https://graph.facebook.com/{$version}/{$igUserId}";

        try {
            // Step 1: create media container
            $container = Http::timeout(25)->asForm()->post("{$base}/media", [
                'image_url' => $payload->imageUrl,
                'caption'   => $payload->captionFor('instagram'),
                'access_token' => $token,
            ]);

            if (!$container->successful()) {
                return [
                    'ok' => false,
                    'message' => 'Instagram media container failed: '.$container->body(),
                    'response' => $container->json(),
                ];
            }

            $creationId = $container->json('id');
            if (!$creationId) {
                return ['ok' => false, 'message' => 'Instagram media container ID missing.'];
            }

            // Step 2: publish container
            $publish = Http::timeout(25)->asForm()->post("{$base}/media_publish", [
                'creation_id' => $creationId,
                'access_token' => $token,
            ]);

            if ($publish->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Instagram post published.',
                    'response' => $publish->json(),
                ];
            }

            return [
                'ok' => false,
                'message' => 'Instagram publish failed: '.$publish->body(),
                'response' => $publish->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('Instagram publish exception', ['post_id' => $payload->postId, 'error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'Instagram exception: '.$e->getMessage()];
        }
    }
}
