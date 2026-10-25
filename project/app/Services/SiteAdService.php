<?php

namespace App\Services;

use App\Models\GeneralSettings;

class SiteAdService
{
    public static function meta(GeneralSettings $gs): array
    {
        $decoded = json_decode($gs->ad_slots_meta ?? '', true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function slotMeta(GeneralSettings $gs, string $key): array
    {
        return self::meta($gs)[$key] ?? ['type' => 'code'];
    }

    public static function isEnabled(array $meta, string $flag): bool
    {
        if (!array_key_exists($flag, $meta)) {
            return true;
        }

        return filter_var($meta[$flag], FILTER_VALIDATE_BOOLEAN);
    }

    public static function render(GeneralSettings $gs, string $key): string
    {
        $slot = config("site_ad_slots.{$key}");
        if (!$slot) {
            return '';
        }

        $field = $slot['field'] ?? $key;
        $meta = self::slotMeta($gs, $key);

        if ($slot['code_only'] ?? false) {
            if (!self::isEnabled($meta, 'code_enabled')) {
                return '';
            }

            return (string) ($gs->{$field} ?? '');
        }

        if (($meta['type'] ?? 'code') === 'image') {
            if (!self::isEnabled($meta, 'image_enabled') || empty($meta['image'])) {
                return '';
            }

            $src = asset('assets/images/site-ads/'.$meta['image']);
            $link = trim((string) ($meta['link'] ?? ''));

            $img = '<img src="'.e($src).'" alt="advertisement" class="site-ad-img" style="max-width:100%;height:auto;">';

            if ($link !== '') {
                return '<a href="'.e($link).'" target="_blank" rel="noopener sponsored">'.$img.'</a>';
            }

            return $img;
        }

        if (!self::isEnabled($meta, 'code_enabled')) {
            return '';
        }

        return (string) ($gs->{$field} ?? '');
    }
}
