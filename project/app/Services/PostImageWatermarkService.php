<?php

namespace App\Services;

use App\Models\GeneralSettings;
use Illuminate\Support\Str;
use Image;

class PostImageWatermarkService
{
    public const POST_WIDTH = 780;

    public const POST_HEIGHT = 438;

    public static function postDir(): string
    {
        return base_path('../assets/images/post');
    }

    /**
     * ফ্রন্টএন্ড যে ফোল্ডার থেকে ইমেজ লোড করে (assets/images/post) সেখান থেকে ফাইল মুছে।
     */
    public static function deletePostImageFiles(?string $imageBig, ?string $imageSmall = null): void
    {
        $dir = self::postDir();

        foreach (array_unique(array_filter([$imageBig, $imageSmall])) as $filename) {
            $path = $dir.'/'.ltrim((string) $filename, '/');

            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public static function logoDir(): string
    {
        return base_path('../assets/images/logo');
    }

    public static function resolveLogoPath(): ?string
    {
        $gs = GeneralSettings::find(1);

        if (!$gs) {
            return null;
        }

        $candidates = array_filter([
            $gs->logo ?? null,
            $gs->footer_logo ?? null,
            $gs->photo_card_logo ?? null,
        ]);

        foreach ($candidates as $file) {
            $path = self::logoDir().'/'.ltrim((string) $file, '/');

            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Downloaded post image resize + site logo watermark. Returns final filename (.jpg).
     */
    public static function processSavedFile(string $filename): ?string
    {
        $dir = self::postDir();
        $sourcePath = $dir.'/'.ltrim($filename, '/');

        if (!is_file($sourcePath)) {
            return null;
        }

        try {
            $img = Image::make($sourcePath)->resize(self::POST_WIDTH, self::POST_HEIGHT, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $logoPath = self::resolveLogoPath();

            if ($logoPath) {
                $logo = Image::make($logoPath);
                $logoWidth = (int) max(70, $img->width() * 0.16);

                $logo->resize($logoWidth, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $img->insert($logo, 'bottom-right', 14, 14);
            }

            $outputName = 'pa_'.time().'_'.Str::random(6).'.jpg';
            $img->encode('jpg', 88)->save($dir.'/'.$outputName);

            if ($outputName !== $filename) {
                @unlink($sourcePath);
            }

            return $outputName;
        } catch (\Throwable $e) {
            return $filename;
        }
    }

    /**
     * Apply watermark to an existing post image file in assets/images/post.
     */
    public static function processExistingFilename(?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }

        return self::processSavedFile($filename);
    }
}
