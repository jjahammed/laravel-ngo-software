<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettings extends Model
{
    protected $fillable = [
        'logo',
        'footer_logo',
        'photo_card',
        'photo_card_logo',
        'photo_card_ads',
        'favicon',
        'loader',
        'admin_loader',
        'title',
        'theme_color',
        'footer_color',
        'tawk_to',
        'is_talkto',
        'is_capcha',
		'is_notice',
		'is_live_tv',
		'is_epaper',
		'epaper_title',
		'epaper_link',
		'is_pool_on',
		
			'facebook_page_link',
			'is_facebook',
		'is_national',
		
		
		
		'email',
        'contact_address',
        'contact_phone',
        'editor_publisher',
        'executive_editor',
        'news_editor',
        'captcha_site_key',
        'captcha_secret_key',
        'disqus',
        'is_disqus',
        'time_zone',
        'copyright_text',
        'copyright_color',
        'footer_text',
        'tags',
        'error_photo',
        'error_title',
        'error_text',
        'driver',
        'smtp_host',
        'smtp_port',
        'email_encryption',
        'smtp_user',
        'smtp_pass',
        'from_email',
        'from_name',
        'is_smtp',
		'header1_728',
'header2_728',
'header3_728',
'header4_728',
'adsense_code',
'search_console',
'homepageads1_970',
'homepageads2_970',
'homepageads3_970',
'homepageads4_970',
'sidebar_ads',
'horizontal_adds1',
'live_tv',
'notice_text',
'adsense_code',
'search_console',


		'lazy_baner',
		'og_baner',
		'social_logo',
        'is_verification_email',
        'version',
        'is_demo_mode',
        'script_name',
        'ad_slots_meta',
        'social_posting_settings',
        'webpush_settings',
    ];

    protected $casts = [
        'social_posting_settings' => 'array',
        'webpush_settings' => 'array',
    ];
    protected $table    = 'generalsettings';
    public $timestamps  = false;

    public static function extractFacebookUsername(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (preg_match('~(?:https?://)?(?:www\.)?facebook\.com/([^/?#]+)~i', $value, $matches)) {
            return $matches[1];
        }

        return ltrim($value, '@/');
    }

    public function facebookPageUsername(): string
    {
        return self::extractFacebookUsername($this->facebook_page_link);
    }

    /**
     * Script identity used for license/update API (stored in generalsettings).
     *
     * @return array{script_name: string, version: string}
     */
    public static function scriptMeta(): array
    {
        $gs = self::find(1);

        $scriptName = ($gs && !empty(trim((string) $gs->script_name)))
            ? trim((string) $gs->script_name)
            : config('updater.script_name', 'Newspaper');

        $version = ($gs && !empty(trim((string) $gs->version)))
            ? trim((string) $gs->version)
            : config('updater.current_version', '1.0.0');

        return [
            'script_name' => $scriptName,
            'version'     => $version,
        ];
    }
}
