<?php

namespace App\Services;

use App\Models\Post;
use App\Models\View;
use Illuminate\Http\Request;

class PostViewService
{
    public static function findPublishedPost(string $category, string $slug): ?Post
    {
        if (ctype_digit($category)) {
            $byId = Post::query()
                ->where('id', (int) $category)
                ->where('slug', $slug)
                ->where('status', 'true')
                ->where('is_pending', 0)
                ->first();

            if ($byId) {
                return $byId;
            }
        }

        return Post::query()
            ->where('slug', $slug)
            ->where('status', 'true')
            ->where('is_pending', 0)
            ->first();
    }

    public static function recordView(Post $post, Request $request): void
    {
        if (! self::shouldCount($request)) {
            return;
        }

        Post::query()->whereKey($post->id)->increment('views_count');

        View::create([
            'post_id' => $post->id,
            'ip_address' => $request->ip(),
        ]);

        PostTrafficService::recordVisit((int) $post->id, $request);
    }

    public static function shouldCount(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return false;
        }

        $ua = strtolower((string) $request->userAgent());

        if ($ua !== '' && preg_match(
            '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|linkedinbot|twitterbot|headless|phantom|selenium|lighthouse|pagespeed|pingdom|gtmetrix/i',
            $ua
        )) {
            return false;
        }

        foreach (['Purpose', 'Sec-Purpose', 'X-Purpose', 'X-Moz'] as $header) {
            $value = strtolower((string) $request->header($header, ''));

            if ($value !== '' && preg_match('/prefetch|preview|prerender|preload/', $value)) {
                return false;
            }
        }

        $dest = strtolower((string) $request->header('Sec-Fetch-Dest', ''));
        if ($dest !== '' && ! in_array($dest, ['document', 'empty'], true)) {
            return false;
        }

        $mode = strtolower((string) $request->header('Sec-Fetch-Mode', ''));
        if ($mode !== '' && ! in_array($mode, ['navigate', 'nested-navigate'], true)) {
            return false;
        }

        return true;
    }
}
