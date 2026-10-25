<?php

namespace App\Services\SocialMedia;

use App\Jobs\PublishPostToSocialMedia;
use App\Models\Post;
use App\Services\WebPushNotificationService;
use App\Services\SocialMedia\Contracts\SocialPlatformPublisher;
use App\Services\SocialMedia\Platforms\FacebookPublisher;
use App\Services\SocialMedia\Platforms\InstagramPublisher;
use App\Services\SocialMedia\Platforms\LinkedInPublisher;
use App\Services\SocialMedia\Platforms\TwitterPublisher;
use Illuminate\Support\Facades\Log;

class SocialMediaPostingService
{
    /** @return SocialPlatformPublisher[] */
    public function publishers(): array
    {
        return [
            new FacebookPublisher(),
            new InstagramPublisher(),
            new LinkedInPublisher(),
            new TwitterPublisher(),
        ];
    }

    public static function shouldAutoPost(Post $post): bool
    {
        SocialPostingSettings::apply();

        if (!config('social_posting.enabled')) {
            return false;
        }

        if ($post->status !== 'true') {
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

    public static function dispatchForPost(Post $post): void
    {
        if (self::shouldAutoPost($post)) {
            PublishPostToSocialMedia::dispatch($post->id)
                ->onQueue(config('social_posting.queue', 'default'));
        }

        WebPushNotificationService::dispatchForPost($post);
    }

    /**
     * @return array<string, array{ok:bool,message:string,response?:mixed}>
     */
    public function publishPost(Post $post): array
    {
        SocialPostingSettings::apply();

        $payload = SocialPostPayload::fromPost($post);
        $results = [];

        foreach ($this->publishers() as $publisher) {
            if (!$publisher->isEnabled()) {
                $results[$publisher->platform()] = [
                    'ok' => false,
                    'message' => ucfirst($publisher->platform()).' skipped (disabled).',
                ];
                continue;
            }

            $result = $publisher->publish($payload);
            $results[$publisher->platform()] = $result;

            Log::info('Social media publish attempt', [
                'platform' => $publisher->platform(),
                'post_id' => $post->id,
                'ok' => $result['ok'],
                'message' => $result['message'],
            ]);
        }

        return $results;
    }
}
