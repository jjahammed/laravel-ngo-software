<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * অতিথি হোমপেজ HTML ক্যাশ — Blade রেন্ডার কমিয়ে প্রথম লোড দ্রুত করে।
 */
class CachePublicHomepage
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->routeIs('frontend.index', 'mobile.frontend.index') || $request->method() !== 'GET') {
            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson() || $request->query('nocache')) {
            return $next($request);
        }

        $langId = (int) \Illuminate\Support\Facades\Cache::remember('default_language_id', 3600, function () {
            return \App\Models\Language::where('is_default', 1)->value('id') ?? 1;
        });
        $cacheKey = 'public_home_html_'.$langId.($request->routeIs('mobile.frontend.index') ? '_mobile' : '_desktop');

        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return response($cached)
                ->header('Content-Type', 'text/html; charset=UTF-8')
                ->header('X-Home-Cache', 'HIT');
        }

        $response = $next($request);

        if ($response->isSuccessful() && $response->headers->get('Content-Type', '') !== ''
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            Cache::put($cacheKey, $response->getContent(), now()->addMinutes(5));
            $response->headers->set('X-Home-Cache', 'MISS');
        }

        return $response;
    }
}
