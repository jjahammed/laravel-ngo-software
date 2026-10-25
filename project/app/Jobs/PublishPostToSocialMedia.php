<?php

namespace App\Jobs;

use App\Models\Post;
use App\Services\SocialMedia\SocialMediaPostingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PublishPostToSocialMedia implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public int $postId)
    {
    }

    public function uniqueId(): string
    {
        return 'social-post-'.$this->postId;
    }

    public function handle(SocialMediaPostingService $service): void
    {
        $post = Post::find($this->postId);

        if (!$post || !SocialMediaPostingService::shouldAutoPost($post)) {
            Log::info('Social media job skipped', ['post_id' => $this->postId]);

            return;
        }

        $results = $service->publishPost($post);

        Log::info('Social media job finished', [
            'post_id' => $post->id,
            'results' => collect($results)->map(fn ($r) => $r['ok'] ?? false)->all(),
        ]);
    }
}
