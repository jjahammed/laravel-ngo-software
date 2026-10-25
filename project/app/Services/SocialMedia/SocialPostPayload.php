<?php

namespace App\Services\SocialMedia;

use App\Models\Post;
use Illuminate\Support\Str;

class SocialPostPayload
{
    public function __construct(
        public readonly int $postId,
        public readonly string $title,
        public readonly string $message,
        public readonly string $url,
        public readonly ?string $imageUrl = null,
    ) {
    }

    public static function fromPost(Post $post): self
    {
        $excerpt = trim(strip_tags((string) ($post->short_description ?: $post->description)));
        $excerpt = Str::limit(preg_replace('/\s+/', ' ', $excerpt), 220);

        $imageUrl = null;
        if (!empty($post->image_big)) {
            $imageUrl = asset('assets/images/post/'.$post->image_big);
        } elseif (!empty($post->rss_image)) {
            $imageUrl = $post->rss_image;
        }

        return new self(
            postId: (int) $post->id,
            title: (string) $post->title,
            message: $excerpt !== '' ? $excerpt : (string) $post->title,
            url: post_details_url($post),
            imageUrl: $imageUrl,
        );
    }

    public function urlWithSource(string $source): string
    {
        $query = http_build_query([
            'utm_source' => $source,
            'utm_medium' => 'social',
        ]);

        return $this->url.(str_contains($this->url, '?') ? '&' : '?').$query;
    }

    public function caption(): string
    {
        return $this->title."\n\n".$this->message."\n\n".$this->url;
    }

    public function captionFor(string $source): string
    {
        $url = $this->urlWithSource($source);

        return $this->title."\n\n".$this->message."\n\n".$url;
    }

    public function tweetText(): string
    {
        $base = $this->title.' '.$this->urlWithSource('twitter');

        return Str::limit($base, 280);
    }
}
