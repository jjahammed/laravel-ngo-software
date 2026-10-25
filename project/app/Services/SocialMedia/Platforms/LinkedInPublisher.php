<?php

namespace App\Services\SocialMedia\Platforms;

use App\Services\SocialMedia\Contracts\SocialPlatformPublisher;
use App\Services\SocialMedia\SocialPostPayload;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LinkedInPublisher implements SocialPlatformPublisher
{
    public function platform(): string
    {
        return 'linkedin';
    }

    public function isEnabled(): bool
    {
        return (bool) config('social_posting.platforms.linkedin')
            && config('social_posting.linkedin.access_token')
            && config('social_posting.linkedin.organization_id');
    }

    public function publish(SocialPostPayload $payload): array
    {
        if (!$this->isEnabled()) {
            return ['ok' => false, 'message' => 'LinkedIn posting is disabled or credentials missing.'];
        }

        $version = config('social_posting.linkedin.api_version', '202405');
        $orgId = config('social_posting.linkedin.organization_id');
        $token = config('social_posting.linkedin.access_token');

        $endpoint = 'https://api.linkedin.com/rest/posts';
        $author = str_starts_with($orgId, 'urn:') ? $orgId : 'urn:li:organization:'.$orgId;

        $body = [
            'author' => $author,
            'commentary' => $payload->captionFor('linkedin'),
            'visibility' => 'PUBLIC',
            'distribution' => [
                'feedDistribution' => 'MAIN_FEED',
                'targetEntities' => [],
                'thirdPartyDistributionChannels' => [],
            ],
            'lifecycleState' => 'PUBLISHED',
            'isReshareDisabledByAuthor' => false,
            'content' => [
                'article' => [
                    'source' => $payload->urlWithSource('linkedin'),
                    'title' => $payload->title,
                    'description' => $payload->message,
                ],
            ],
        ];

        try {
            $response = Http::timeout(25)
                ->withHeaders([
                    'Authorization' => 'Bearer '.$token,
                    'LinkedIn-Version' => $version,
                    'X-Restli-Protocol-Version' => '2.0.0',
                    'Content-Type' => 'application/json',
                ])
                ->post($endpoint, $body);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'LinkedIn post created.',
                    'response' => $response->json(),
                ];
            }

            Log::warning('LinkedIn publish failed', [
                'post_id' => $payload->postId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return [
                'ok' => false,
                'message' => 'LinkedIn API error: '.$response->body(),
                'response' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error('LinkedIn publish exception', ['post_id' => $payload->postId, 'error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'LinkedIn exception: '.$e->getMessage()];
        }
    }
}
