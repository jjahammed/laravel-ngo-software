<?php

namespace App\Jobs;

use App\Models\Post;
use App\Services\WebPushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPostPublishedWebPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 120;

    public function __construct(public int $postId)
    {
    }

    public function handle(): void
    {
        $post = Post::find($this->postId);

        if (! $post) {
            return;
        }

        WebPushNotificationService::notifyPublishedPost($post);
    }
}
