<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['name', 'link', 'icon'];
    protected $table    = 'social_links';
    public $timestamps  = false;

    public static function platformIcons(): array
    {
        return [
            'facebook'  => 'fab fa-facebook-f',
            'twitter'   => 'fab fa-twitter',
            'instagram' => 'fab fa-instagram',
            'linkedin'  => 'fab fa-linkedin-in',
            'youtube'   => 'fab fa-youtube',
            'vimeo'     => 'fab fa-vimeo-v',
            'pinterest' => 'fab fa-pinterest-p',
        ];
    }

    public static function platformLabels(): array
    {
        return [
            'facebook'  => 'Facebook',
            'twitter'   => 'Twitter / X',
            'instagram' => 'Instagram',
            'linkedin'  => 'LinkedIn',
            'youtube'   => 'YouTube',
            'vimeo'     => 'Vimeo',
            'pinterest' => 'Pinterest',
        ];
    }

    public static function resolveIcon(?string $icon, ?string $platform = null): string
    {
        $icons = self::platformIcons();
        $platformKey = strtolower(trim((string) $platform));

        if ($platformKey !== '' && isset($icons[$platformKey])) {
            return $icons[$platformKey];
        }

        $icon = trim((string) $icon);
        if ($icon === '') {
            return 'fas fa-link';
        }

        // Legacy Font Awesome 4 / Line Awesome classes → FA5 brands
        $legacy = [
            'fa fa-facebook'        => 'fab fa-facebook-f',
            'fa fa-facebook-f'      => 'fab fa-facebook-f',
            'fa fa-facebook-square' => 'fab fa-facebook-square',
            'fa fa-twitter'         => 'fab fa-twitter',
            'fa fa-instagram'       => 'fab fa-instagram',
            'fa fa-linkedin'        => 'fab fa-linkedin-in',
            'fa fa-youtube'         => 'fab fa-youtube',
            'fa fa-vimeo'           => 'fab fa-vimeo-v',
            'fa fa-pinterest'       => 'fab fa-pinterest-p',
            'lab la-facebook-f'     => 'fab fa-facebook-f',
            'lab la-facebook'       => 'fab fa-facebook-f',
            'lab la-twitter'        => 'fab fa-twitter',
            'lab la-instagram'      => 'fab fa-instagram',
            'lab la-linkedin-in'    => 'fab fa-linkedin-in',
            'lab la-linkedin'       => 'fab fa-linkedin-in',
            'lab la-youtube'        => 'fab fa-youtube',
            'lab la-vimeo-v'        => 'fab fa-vimeo-v',
            'lab la-pinterest-p'    => 'fab fa-pinterest-p',
        ];

        $normalizedIcon = preg_replace('/\s+/', ' ', $icon);

        return $legacy[$normalizedIcon] ?? $icon;
    }

    /** Font Awesome 4 classes for mobile views (legacy mobile asset bundle). */
    public static function resolveMobileIcon(?string $icon, ?string $platform = null): string
    {
        $resolved = self::resolveIcon($icon, $platform);

        $toFa4 = [
            'fab fa-facebook-f'      => 'fa fa-facebook',
            'fab fa-facebook-square' => 'fa fa-facebook-square',
            'fab fa-twitter'         => 'fa fa-twitter',
            'fab fa-instagram'       => 'fa fa-instagram',
            'fab fa-linkedin-in'     => 'fa fa-linkedin',
            'fab fa-youtube'         => 'fa fa-youtube',
            'fab fa-pinterest-p'     => 'fa fa-pinterest',
            'fab fa-vimeo-v'         => 'fa fa-vimeo',
            'fas fa-link'            => 'fa fa-link',
        ];

        if (isset($toFa4[$resolved])) {
            return $toFa4[$resolved];
        }

        if (str_starts_with($resolved, 'fa ')) {
            return $resolved;
        }

        return 'fa fa-link';
    }
}
