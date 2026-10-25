<?php

namespace App\Services;

use App\Models\PostTrafficStat;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PostTrafficService
{
    public const SOCIAL_SOURCES = ['facebook', 'instagram', 'linkedin', 'twitter', 'youtube', 'whatsapp', 'telegram'];

    public const SEARCH_SOURCES = ['google', 'bing', 'yahoo', 'duckduckgo'];

    public const SOURCES = [
        'website'   => ['label' => 'Website',   'label_bn' => 'ওয়েবসাইট',       'icon' => 'fas fa-globe',          'color' => '#8B5CF6', 'group' => 'website'],
        'facebook'  => ['label' => 'Facebook',  'label_bn' => 'ফেসবুক',          'icon' => 'fab fa-facebook-f',     'color' => '#1877F2', 'group' => 'social'],
        'instagram' => ['label' => 'Instagram', 'label_bn' => 'ইনস্টাগ্রাম',     'icon' => 'fab fa-instagram',      'color' => '#E1306C', 'group' => 'social'],
        'linkedin'  => ['label' => 'LinkedIn',  'label_bn' => 'লিংকডইন',         'icon' => 'fab fa-linkedin-in',    'color' => '#0A66C2', 'group' => 'social'],
        'twitter'   => ['label' => 'Twitter/X', 'label_bn' => 'টুইটার',          'icon' => 'fab fa-twitter',        'color' => '#1DA1F2', 'group' => 'social'],
        'youtube'   => ['label' => 'YouTube',   'label_bn' => 'ইউটিউব',          'icon' => 'fab fa-youtube',        'color' => '#FF0000', 'group' => 'social'],
        'whatsapp'  => ['label' => 'WhatsApp',  'label_bn' => 'হোয়াটসঅ্যাপ',    'icon' => 'fab fa-whatsapp',       'color' => '#25D366', 'group' => 'social'],
        'telegram'  => ['label' => 'Telegram',  'label_bn' => 'টেলিগ্রাম',       'icon' => 'fab fa-telegram-plane', 'color' => '#0088CC', 'group' => 'social'],
        'google'    => ['label' => 'Google',    'label_bn' => 'গুগল',            'icon' => 'fab fa-google',         'color' => '#EA4335', 'group' => 'search'],
        'bing'      => ['label' => 'Bing',      'label_bn' => 'বিং',              'icon' => 'fab fa-microsoft',      'color' => '#00809D', 'group' => 'search'],
        'yahoo'     => ['label' => 'Yahoo',     'label_bn' => 'ইয়াহু',           'icon' => 'fab fa-yahoo',          'color' => '#6001D2', 'group' => 'search'],
        'duckduckgo'=> ['label' => 'DuckDuckGo','label_bn' => 'ডাকডাকগো',        'icon' => 'fas fa-search',         'color' => '#DE5833', 'group' => 'search'],
        'other'     => ['label' => 'Other',     'label_bn' => 'অন্যান্য',         'icon' => 'fas fa-ellipsis-h',     'color' => '#94A3B8', 'group' => 'other'],
    ];

    public static function recordVisit(int $postId, Request $request): void
    {
        $source = self::resolveSource($request);

        if ($source === 'direct') {
            $source = 'website';
        }

        $stat = PostTrafficStat::firstOrCreate(
            ['post_id' => $postId, 'source' => $source],
            ['visits' => 0]
        );

        $stat->increment('visits');
    }

    public static function resolveSource(Request $request): string
    {
        $utm = strtolower(trim((string) $request->query('utm_source', '')));
        if ($utm !== '') {
            return self::normalizeSource($utm);
        }

        $referer = strtolower(trim((string) $request->headers->get('referer', '')));
        if ($referer === '') {
            return 'website';
        }

        $host = self::normalizeHost(parse_url($referer, PHP_URL_HOST) ?? '');

        return self::sourceFromHost($host, $request);
    }

    public static function normalizeSource(string $value): string
    {
        $value = strtolower(trim($value));

        $map = [
            'direct' => 'website',
            'website' => 'website',
            'fb' => 'facebook',
            'facebook' => 'facebook',
            'ig' => 'instagram',
            'instagram' => 'instagram',
            'linkedin' => 'linkedin',
            'li' => 'linkedin',
            'twitter' => 'twitter',
            'x' => 'twitter',
            'google' => 'google',
            'g' => 'google',
            'bing' => 'bing',
            'yahoo' => 'yahoo',
            'duckduckgo' => 'duckduckgo',
            'ddg' => 'duckduckgo',
            'youtube' => 'youtube',
            'yt' => 'youtube',
            'whatsapp' => 'whatsapp',
            'wa' => 'whatsapp',
            'telegram' => 'telegram',
            'tg' => 'telegram',
        ];

        if (isset($map[$value])) {
            return $map[$value];
        }

        if (array_key_exists($value, self::SOURCES)) {
            return $value;
        }

        return 'other';
    }

    public static function sourceFromHost(string $host, ?Request $request = null): string
    {
        $host = self::normalizeHost($host);

        if ($host === '') {
            return 'website';
        }

        if (self::isSameSite($host, $request)) {
            return 'website';
        }

        $patterns = [
            'facebook'   => ['facebook.com', 'fb.com', 'fb.me', 'm.facebook.com'],
            'instagram'  => ['instagram.com', 'l.instagram.com'],
            'linkedin'   => ['linkedin.com', 'lnkd.in'],
            'twitter'    => ['twitter.com', 'x.com', 't.co', 'mobile.twitter.com'],
            'google'     => ['google.com', 'google.com.bd', 'google.co.uk', 'google.co.in'],
            'bing'       => ['bing.com'],
            'yahoo'      => ['yahoo.com', 'search.yahoo.com'],
            'duckduckgo' => ['duckduckgo.com'],
            'youtube'    => ['youtube.com', 'youtu.be', 'm.youtube.com'],
            'whatsapp'   => ['whatsapp.com', 'web.whatsapp.com', 'wa.me'],
            'telegram'   => ['telegram.org', 't.me', 'web.telegram.org'],
        ];

        foreach ($patterns as $source => $hosts) {
            foreach ($hosts as $needle) {
                if ($host === $needle || str_ends_with($host, '.'.$needle)) {
                    return $source;
                }
            }
        }

        return 'other';
    }

    protected static function normalizeHost(?string $host): string
    {
        $host = strtolower(trim((string) $host));
        $host = preg_replace('/^www\./', '', $host);
        $host = preg_replace('/:\d+$/', '', $host);

        return $host;
    }

    protected static function isSameSite(string $host, ?Request $request = null): bool
    {
        $host = self::normalizeHost($host);

        if ($host === '') {
            return false;
        }

        $candidates = [];

        if ($request) {
            $candidates[] = self::normalizeHost($request->getHost());
            $candidates[] = self::normalizeHost($request->getHttpHost());
        }

        $appHost = parse_url(config('app.url', ''), PHP_URL_HOST);
        if ($appHost) {
            $candidates[] = self::normalizeHost($appHost);
        }

        $candidates = array_values(array_unique(array_filter($candidates)));
        $localHosts = ['localhost', '127.0.0.1', '::1'];

        foreach ($candidates as $candidate) {
            if ($host === $candidate) {
                return true;
            }

            if (in_array($host, $localHosts, true) && in_array($candidate, $localHosts, true)) {
                return true;
            }
        }

        foreach ($candidates as $candidate) {
            if ($candidate !== '' && (str_ends_with($host, '.'.$candidate) || str_ends_with($candidate, '.'.$host))) {
                return true;
            }
        }

        return false;
    }

    public static function label(string $source, bool $bangla = false): string
    {
        $meta = self::meta($source);

        return $bangla ? ($meta['label_bn'] ?? $meta['label']) : $meta['label'];
    }

    public static function meta(string $source): array
    {
        if ($source === 'direct') {
            $source = 'website';
        }

        return self::SOURCES[$source] ?? self::SOURCES['other'];
    }

    protected static function visitsFor(Collection $stats, string $source): int
    {
        if ($source === 'website') {
            return (int) ($stats->get('website')?->visits ?? 0)
                + (int) ($stats->get('direct')?->visits ?? 0);
        }

        return (int) ($stats->get($source)?->visits ?? 0);
    }

    protected static function sumSources(Collection $stats, array $sources): int
    {
        return (int) collect($sources)->sum(fn ($key) => self::visitsFor($stats, $key));
    }

    /**
     * Website views = tracked internal visits + remaining views not assigned to external sources.
     */
    protected static function resolveWebsiteTotal(Collection $stats, int $totalViews): int
    {
        $trackedWebsite = self::visitsFor($stats, 'website');
        $socialTotal = self::sumSources($stats, self::SOCIAL_SOURCES);
        $searchTotal = self::sumSources($stats, self::SEARCH_SOURCES);
        $otherTotal = self::visitsFor($stats, 'other');
        $externalTotal = $socialTotal + $searchTotal + $otherTotal;

        $derivedWebsite = max(0, $totalViews - $externalTotal);

        return max($trackedWebsite, $derivedWebsite);
    }

    protected static function buildSourceRow(string $key, Collection $stats, int $totalViews): array
    {
        $meta = self::meta($key);
        $visits = self::visitsFor($stats, $key);

        return [
            'source'   => $key,
            'label'    => $meta['label'],
            'label_bn' => $meta['label_bn'],
            'visits'   => $visits,
            'percent'  => $totalViews > 0 ? round(($visits / $totalViews) * 100, 1) : 0,
            'icon'     => $meta['icon'],
            'color'    => $meta['color'],
            'group'    => $meta['group'],
        ];
    }

    /** @return array<int, Collection<int, PostTrafficStat>> */
    public static function summaryForPosts(array $postIds): array
    {
        if ($postIds === []) {
            return [];
        }

        return PostTrafficStat::whereIn('post_id', $postIds)
            ->orderByDesc('visits')
            ->get()
            ->groupBy('post_id')
            ->all();
    }

    public static function statsForPost(int $postId): Collection
    {
        return PostTrafficStat::where('post_id', $postId)
            ->orderByDesc('visits')
            ->get()
            ->keyBy('source');
    }

    public static function renderListCell(int $postId, string $title, Collection $stats, int $totalViews = 0): string
    {
        return '<button type="button" class="post-traffic-btn ts-traffic-btn" data-id="'.$postId.'" data-title="'.e($title).'">'
            .'<i class="fas fa-chart-pie"></i> '
            .'<span>'.e(__('ট্রাফিক')).'</span>'
            .'</button>';
    }

    public static function aggregatedStats(?array $postIds = null): Collection
    {
        $query = PostTrafficStat::query()
            ->selectRaw('source, SUM(visits) as visits')
            ->groupBy('source');

        if ($postIds !== null) {
            if ($postIds === []) {
                return collect();
            }
            $query->whereIn('post_id', $postIds);
        }

        return $query->get()->map(function ($row) {
            $stat = new PostTrafficStat();
            $stat->source = $row->source;
            $stat->visits = (int) $row->visits;

            return $stat;
        })->keyBy('source');
    }

    public static function dashboardWidget(int $totalViews, ?array $postIds = null): array
    {
        $stats = self::aggregatedStats($postIds);
        $websiteTotal = self::resolveWebsiteTotal($stats, $totalViews);
        $tracked = (int) $stats->sum(fn ($row) => (int) $row->visits);

        $displayKeys = ['website', 'facebook', 'google', 'youtube', 'twitter'];

        $cards = collect($displayKeys)->map(function (string $key) use ($stats, $totalViews, $websiteTotal) {
            $visits = $key === 'website'
                ? $websiteTotal
                : self::visitsFor($stats, $key);
            $meta = self::meta($key);

            return [
                'source'   => $key,
                'label'    => $key === 'website' ? 'Direct' : $meta['label'],
                'label_bn' => $meta['label_bn'],
                'visits'   => $visits,
                'percent'  => $totalViews > 0 ? round(($visits / $totalViews) * 100, 1) : 0,
                'icon'     => $key === 'website' ? 'fas fa-home' : $meta['icon'],
                'color'    => $key === 'website' ? '#8B5CF6' : $meta['color'],
            ];
        })->values()->all();

        return [
            'total_views'    => $totalViews,
            'tracked_visits' => $tracked,
            'cards'          => $cards,
        ];
    }

    public static function detailPayload(int $postId, string $title, int $totalViews): array
    {
        $stats = self::statsForPost($postId);
        $tracked = (int) $stats->sum(fn ($row) => (int) $row->visits);

        $socialItems = collect(self::SOCIAL_SOURCES)
            ->map(fn ($key) => self::buildSourceRow($key, $stats, $totalViews))
            ->sortByDesc('visits')
            ->values();

        $searchItems = collect(self::SEARCH_SOURCES)
            ->map(fn ($key) => self::buildSourceRow($key, $stats, $totalViews))
            ->sortByDesc('visits')
            ->values();

        $other = self::buildSourceRow('other', $stats, $totalViews);

        $socialTotal = (int) $socialItems->sum('visits');
        $searchTotal = (int) $searchItems->sum('visits');
        $otherTotal = (int) $other['visits'];
        $websiteTotal = self::resolveWebsiteTotal($stats, $totalViews);

        $website = self::buildSourceRow('website', $stats, $totalViews);
        $website['visits'] = $websiteTotal;
        $website['percent'] = $totalViews > 0 ? round(($websiteTotal / $totalViews) * 100, 1) : 0;
        $website['note_bn'] = 'ওয়েবসাইট থেকে সরাসরি + অভ্যন্তরীণ লিংক';

        return [
            'post_id'        => $postId,
            'title'          => $title,
            'total_views'    => $totalViews,
            'tracked_visits' => $tracked,
            'summary'        => [
                'website' => [
                    'label_bn' => 'ওয়েবসাইট',
                    'visits'   => $websiteTotal,
                    'percent'  => $website['percent'],
                ],
                'social' => [
                    'label_bn' => 'সোশ্যাল মিডিয়া',
                    'visits'   => $socialTotal,
                    'percent'  => $totalViews > 0 ? round(($socialTotal / $totalViews) * 100, 1) : 0,
                ],
                'search' => [
                    'label_bn' => 'সার্চ ইঞ্জিন',
                    'visits'   => $searchTotal,
                    'percent'  => $totalViews > 0 ? round(($searchTotal / $totalViews) * 100, 1) : 0,
                ],
                'other' => [
                    'label_bn' => 'অন্যান্য',
                    'visits'   => $otherTotal,
                    'percent'  => $totalViews > 0 ? round(($otherTotal / $totalViews) * 100, 1) : 0,
                ],
            ],
            'website'  => $website,
            'social'   => $socialItems,
            'search'   => $searchItems,
            'other'    => $other,
        ];
    }
}
