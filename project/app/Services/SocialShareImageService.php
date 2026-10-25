<?php

namespace App\Services;

use App\Models\GeneralSettings;
use App\Models\Post;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;

class SocialShareImageService
{
    private const VERSION = 'v7';

    public static function cacheDirectory(): string
    {
        $dir = base_path('../assets/cache/og');

        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        return $dir;
    }

    public static function cacheFileName(Post $post): string
    {
        $stamp = optional($post->updated_at)->timestamp ?: $post->id;

        return $post->id . '_' . $stamp . '_' . self::VERSION . '.jpg';
    }

    public static function publicRelativePath(Post $post): string
    {
        return 'assets/cache/og/' . self::cacheFileName($post);
    }

    public static function absoluteUrl(Post $post): string
    {
        return self::absoluteAsset(self::publicRelativePath($post));
    }

    public static function absoluteAsset(string $relativePath): string
    {
        $url = asset($relativePath);

        if (app()->environment('production') || (request()->isSecure())) {
            $url = preg_replace('#^http:#i', 'https:', $url);
        }

        return $url;
    }

    /**
     * Generate branded OG image if missing and return a public static JPG URL.
     */
    public static function ensure(Post $post): string
    {
        $cacheFile = self::cacheDirectory() . DIRECTORY_SEPARATOR . self::cacheFileName($post);

        if (!file_exists($cacheFile) || filesize($cacheFile) < 1000) {
            self::generate($post, $cacheFile);
        }

        if (!file_exists($cacheFile) || filesize($cacheFile) < 1000) {
            return self::fallbackImageUrl($post);
        }

        return self::absoluteUrl($post);
    }

    public static function fallbackImageUrl(Post $post): string
    {
        if (!empty($post->image_big)) {
            return self::absoluteAsset('assets/images/post/' . $post->image_big);
        }

        if (!empty($post->image_small)) {
            return self::absoluteAsset('assets/images/post/' . $post->image_small);
        }

        $gs = GeneralSettings::find(1);
        if ($gs && !empty($gs->og_baner)) {
            return self::absoluteAsset('assets/images/logo/' . $gs->og_baner);
        }

        return self::absoluteUrl($post);
    }

    public static function generate(Post $post, ?string $cacheFile = null): ?string
    {
        $cacheFile = $cacheFile ?: self::cacheDirectory() . DIRECTORY_SEPARATOR . self::cacheFileName($post);
        $gs = GeneralSettings::find(1);

        $width  = 1200;
        $height = 630;
        $barH   = 90;
        $imgH   = $height - $barH;

        $assetPath = fn ($p) => base_path('../assets/' . ltrim($p, '/'));
        $cacheDir  = self::cacheDirectory();

        $brand = $gs->theme_color ?? '#e63946';
        if (!preg_match('/^#?[0-9a-fA-F]{6}$/', (string) $brand)) {
            $brand = '#e63946';
        }
        $brand = '#' . ltrim($brand, '#');

        $sourcePath = self::resolvePostImagePath($post, $assetPath, $cacheDir);

        try {
            $canvas = Image::canvas($width, $height, '#ffffff');

            if ($sourcePath && file_exists($sourcePath)) {
                $news = Image::make($sourcePath)->fit($width, $imgH, null, 'center');
            } else {
                $news = Image::canvas($width, $imgH, '#e9edf1');
            }
            $canvas->insert($news, 'top-left', 0, 0);

            $logoFile = ($gs && $gs->social_logo) ? $gs->social_logo : ($gs->logo ?? null);
            if ($logoFile) {
                $logoPath = $assetPath('images/logo/' . $logoFile);
                if (file_exists($logoPath)) {
                    $logoBar = self::buildLogoBar($logoPath, $width, $barH);
                    $canvas->insert($logoBar, 'top-left', 0, $imgH);
                } else {
                    $canvas->rectangle(0, $imgH, $width, $height, function ($draw) use ($brand) {
                        $draw->background($brand);
                    });
                }
            } else {
                $canvas->rectangle(0, $imgH, $width, $height, function ($draw) use ($brand) {
                    $draw->background($brand);
                });
            }

            $canvas->encode('jpg', 90)->save($cacheFile);
        } catch (\Throwable $e) {
            report($e);

            if ($sourcePath && file_exists($sourcePath)) {
                Image::make($sourcePath)
                    ->fit($width, $height, null, 'center')
                    ->encode('jpg', 90)
                    ->save($cacheFile);
            } else {
                Image::canvas($width, $height, '#e9edf1')
                    ->encode('jpg', 90)
                    ->save($cacheFile);
            }
        }

        return file_exists($cacheFile) ? $cacheFile : null;
    }

    private static function resolvePostImagePath(Post $post, callable $assetPath, string $cacheDir): ?string
    {
        if (!empty($post->image_big)) {
            $local = $assetPath('images/post/' . $post->image_big);
            if (file_exists($local)) {
                return $local;
            }
        }

        if (!empty($post->image_small)) {
            $local = $assetPath('images/post/' . $post->image_small);
            if (file_exists($local)) {
                return $local;
            }
        }

        if (!empty($post->rss_image) && filter_var($post->rss_image, FILTER_VALIDATE_URL)) {
            $remoteCache = $cacheDir . DIRECTORY_SEPARATOR . 'rss_' . md5($post->rss_image) . '.jpg';
            if (!file_exists($remoteCache) || filesize($remoteCache) < 100) {
                try {
                    $response = Http::timeout(12)
                        ->withOptions(['verify' => false])
                        ->get($post->rss_image);
                    if ($response->successful() && strlen($response->body()) > 100) {
                        file_put_contents($remoteCache, $response->body());
                    }
                } catch (\Throwable $e) {
                    $body = @file_get_contents($post->rss_image);
                    if ($body) {
                        file_put_contents($remoteCache, $body);
                    }
                }
            }
            if (file_exists($remoteCache) && filesize($remoteCache) > 100) {
                return $remoteCache;
            }
        }

        return null;
    }

    private static function buildLogoBar(string $logoPath, int $width, int $barH)
    {
        $logo = Image::make($logoPath);

        $logo->resize($width, $barH, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $bar = Image::canvas($width, $barH, '#ffffff');
        $bar->insert($logo, 'center');

        return $bar;
    }
}
