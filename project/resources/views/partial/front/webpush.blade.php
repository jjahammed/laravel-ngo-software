@php
    \App\Services\WebPushSettings::apply();
    $webPushHost = parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost();
    $webPushEnabled = (bool) config('webpush.enabled')
        && ! empty(config('webpush.vapid.public_key'))
        && ! empty(config('webpush.vapid.private_key'));
    $displayHost = str_starts_with($webPushHost, 'www.') ? $webPushHost : 'www.'.$webPushHost;
    $siteName = $gs->title ?? config('app.name', 'News Portal');
    $siteLogo = asset('assets/images/' . (! empty($gs->favicon) ? $gs->favicon : ($gs->logo ?? 'noimage.png')));
    $themeColor = $gs->theme_color ?? '#012e48';
    $themeHex = ltrim($themeColor, '#');
    if (strlen($themeHex) === 3) {
        $themeHex = $themeHex[0].$themeHex[0].$themeHex[1].$themeHex[1].$themeHex[2].$themeHex[2];
    }
    $themeRgb = strlen($themeHex) === 6
        ? hexdec(substr($themeHex, 0, 2)).', '.hexdec(substr($themeHex, 2, 2)).', '.hexdec(substr($themeHex, 4, 2))
        : '1, 46, 72';
@endphp

@if ($webPushEnabled)
<div id="webpush-root" class="wp-push-root" style="--wp-theme: {{ $themeColor }}; --wp-theme-rgb: {{ $themeRgb }};">
    <div id="webpush-backdrop" class="wp-backdrop" hidden aria-hidden="true"></div>

    <div id="webpush-permission" class="wp-perm" hidden aria-live="polite" role="dialog" aria-labelledby="wpPermTitle">
        <div class="wp-perm__shell">
            <div class="wp-perm__top">
                <div class="wp-perm__brand">
                    <img src="{{ $siteLogo }}" alt="" class="wp-perm__logo">
                    <div class="wp-perm__brand-text">
                        <span class="wp-perm__site">{{ $siteName }}</span>
                        <span class="wp-perm__host">{{ $displayHost }}</span>
                    </div>
                </div>
                <button type="button" class="wp-perm__close" data-webpush-dismiss aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>

            <div class="wp-perm__content">
                <div class="wp-perm__icon" aria-hidden="true">
                    <i class="las la-bell"></i>
                </div>
                <div class="wp-perm__copy">
                    <h3 id="wpPermTitle" class="wp-perm__title">নোটিফিকেশন চালু করুন</h3>
                    <p class="wp-perm__desc">নতুন ও গুরুত্বপূর্ণ নিউজ প্রকাশ হলে তাৎক্ষণিক সতর্কতা পাবেন।</p>
                </div>
            </div>

            <div class="wp-perm__actions">
                <button type="button" class="wp-perm__btn wp-perm__btn--primary" data-webpush-allow>
                    <i class="las la-check"></i> অনুমতি দিন
                </button>
                <button type="button" class="wp-perm__btn wp-perm__btn--ghost" data-webpush-dismiss>পরে দেখব</button>
                <button type="button" class="wp-perm__btn wp-perm__btn--text" data-webpush-block>ব্লক করুন</button>
            </div>
        </div>
    </div>

    <div id="webpush-news" class="wp-perm" hidden aria-live="assertive" role="dialog" aria-labelledby="wpNewsTitle">
        <div class="wp-perm__shell">
            <div class="wp-perm__top">
                <div class="wp-perm__brand">
                    <img src="{{ $siteLogo }}" alt="" class="wp-perm__logo">
                    <div class="wp-perm__brand-text">
                        <span class="wp-perm__site">{{ $siteName }}</span>
                        <span class="wp-perm__host">{{ $displayHost }}</span>
                    </div>
                </div>
                <button type="button" class="wp-perm__close" data-webpush-news-close aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>

            <div class="wp-perm__content wp-perm__content--news">
                <div class="wp-perm__icon" id="wpNewsIcon" aria-hidden="true">
                    <img src="" alt="" class="wp-perm__thumb" hidden>
                    <i class="las la-bell wp-perm__bell"></i>
                </div>
                <div class="wp-perm__copy">
                    <h3 id="wpNewsTitle" class="wp-perm__title">নতুন নিউজ</h3>
                    <p class="wp-perm__desc" id="wpNewsDesc" hidden></p>
                </div>
            </div>

            <div class="wp-perm__actions">
                <button type="button" class="wp-perm__btn wp-perm__btn--primary" data-webpush-news-read>
                    <i class="las la-check"></i> নিউজ পড়ুন
                </button>
                <button type="button" class="wp-perm__btn wp-perm__btn--ghost" data-webpush-news-close>পরে দেখব</button>
                <button type="button" class="wp-perm__btn wp-perm__btn--text" data-webpush-news-close>বন্ধ করুন</button>
            </div>
        </div>
    </div>

    <div id="webpush-manage" class="wp-perm" hidden aria-live="polite" role="dialog" aria-labelledby="wpManageTitle">
        <div class="wp-perm__shell">
            <div class="wp-perm__top">
                <div class="wp-perm__brand">
                    <img src="{{ $siteLogo }}" alt="" class="wp-perm__logo">
                    <div class="wp-perm__brand-text">
                        <span class="wp-perm__site">{{ $siteName }}</span>
                        <span class="wp-perm__host">{{ $displayHost }}</span>
                    </div>
                </div>
                <button type="button" class="wp-perm__close" data-webpush-manage-close aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>

            <div class="wp-perm__content">
                <div class="wp-perm__icon" aria-hidden="true">
                    <i class="las la-bell"></i>
                </div>
                <div class="wp-perm__copy">
                    <h3 id="wpManageTitle" class="wp-perm__title">নোটিফিকেশন চালু আছে</h3>
                    <p class="wp-perm__desc">নতুন ও গুরুত্বপূর্ণ নিউজ প্রকাশ হলে তাৎক্ষণিক সতর্কতা পাবেন।</p>
                </div>
            </div>

            <div class="wp-perm__actions">
                <button type="button" class="wp-perm__btn wp-perm__btn--primary" data-webpush-unsubscribe>
                    <i class="las la-bell-slash"></i> বন্ধ করুন
                </button>
                <button type="button" class="wp-perm__btn wp-perm__btn--ghost" data-webpush-manage-close>ঠিক আছে</button>
            </div>
        </div>
    </div>

    <button type="button" id="webpush-bell" class="wp-fab" aria-pressed="false" title="নোটিফিকেশন">
        <span class="wp-fab__ring"></span>
        <span class="wp-fab__btn">
            <i class="las la-bell"></i>
        </span>
        <span class="wp-fab__label">নোটিফিকেশন</span>
    </button>
</div>

<script>
    window.webPushConfig = {
        enabled: @json($webPushEnabled),
        vapid_public_key: @json(config('webpush.vapid.public_key')),
        site_host: @json($webPushHost),
        site_logo: @json($siteLogo),
        theme_color: @json($themeColor)
    };
</script>
@endif
