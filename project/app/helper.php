<?php 

if (!function_exists('is_mobile_view')) {
    function is_mobile_view(): bool
    {
        return (bool) request()->attributes->get('is_mobile_view', false);
    }
}

if (!function_exists('device_view')) {
    function device_view(string $view, array $data = [])
    {
        if (is_mobile_view()) {
            $mobileView = 'mobile.'.preg_replace('#^frontend\.#', '', $view);
            if (view()->exists($mobileView)) {
                return view($mobileView, $data);
            }
        }

        return view($view, $data);
    }
}

if (!function_exists('front_route')) {
    function front_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $mobileName = 'mobile.'.$name;

        if (is_mobile_view() && \Illuminate\Support\Facades\Route::has($mobileName)) {
            return route($mobileName, $parameters, $absolute);
        }

        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('is_mobile_home_category')) {
    function is_mobile_home_category($category): bool
    {
        if (! $category) {
            return false;
        }

        $title = mb_strtolower(trim((string) ($category->title ?? '')));
        $slug = mb_strtolower(trim((string) ($category->slug ?? '')));

        return in_array($title, ['প্রচ্ছদ', 'home', 'হোম', 'front page'], true)
            || in_array($slug, ['home', 'prachchad', 'prochchad', 'front-page', 'index', 'প্রচ্ছদ'], true);
    }
}

if (!function_exists('post_details_url')) {
    /**
     * ছোট নিউজ URL — শুধু ID (যেমন: /news/687)
     *
     * @param  \App\Models\Post|object|int  $post
     */
    function post_details_url($post): string
    {
        $id = is_object($post) ? (int) $post->id : (int) $post;

        return front_route('frontend.post.details', $id);
    }
}

if (!function_exists('slug_create') ) {
    function slug_create($val) {
        $slug = preg_replace('/\s+/u', '-', trim($val));
        return $slug;
    }
}

if (!function_exists('post_image_url')) {
    /**
     * ফ্রন্টএন্ড/অ্যাডমিন — লোকাল image_big না থাকলে rss_image (external URL) ব্যবহার।
     */
    function post_image_url($post): string
    {
        if (!$post) {
            return asset('assets/images/nopic.png');
        }

        if (!empty($post->image_big)) {
            return asset('assets/images/post/'.$post->image_big);
        }

        if (!empty($post->rss_image)) {
            return $post->rss_image;
        }

        return asset('assets/images/nopic.png');
    }
}

if (!function_exists('post_image_src')) {
    /** lazyload placeholder সহ data-src রিটার্ন */
    function post_image_src($post): array
    {
        return [
            'src' => post_image_url($post),
            'is_external' => empty($post->image_big) && !empty($post->rss_image),
        ];
    }
}

if(!function_exists('advertisement')){
    function advertisement(){
        $index_bottom = App\Models\Advertisement::inRandomOrder()
                                        ->where('add_placement','index_bottom')
                                        ->where('addSize','size_728')
                                        ->where('status',1)
                                        ->first(); 
        return $index_bottom;
    }
}

if(!function_exists('sidebar_banner')){
    function sidebar_banner(){
        $sidebar_banner = App\Models\Advertisement::inRandomOrder()
                                        ->where('add_placement','sidebar_bottom')
                                        ->where('addSize','size_468')
                                        ->where('status',1)
                                        ->first(); 
        return $sidebar_banner;
    }
}

if(!function_exists('sponsor_banner')){
    function sponsor_banner(){
        $sponsor_banners     = App\Models\Advertisement::inRandomOrder()
                                        ->where('add_placement','sponsor')
                                        ->where('addSize','size_468')
                                        ->where('status',1)
                                        ->take(2)
                                        ->get();
        return $sponsor_banners;
    }
}

if(!function_exists('header_ads')){

    function header_ads(){
        $header_ads   = App\Models\Advertisement::inRandomOrder()
                                ->where('add_placement','header')
                                ->where('addSize','size_728')
                                ->where('status',1)
                                ->inRandomOrder()
                                ->limit(1)
                                ->first(); 
        return $header_ads;
    }
}

if (! function_exists('bn_num')) {
    /** ইংরেজি সংখ্যাকে বাংলা সংখ্যায় রূপান্তর (১, ২, ৩...) */
    function bn_num($value): string
    {
        static $map = [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ];

        return strtr((string) $value, $map);
    }
}

if (! function_exists('bn_date')) {
    /**
     * তারিখ/সময় বাংলায় ফরম্যাট — উদাহরণ: ২৯ মে ২০২৬, ১০:৩০ পূর্বাহ্ণ
     *
     * @param  \Carbon\CarbonInterface|\DateTimeInterface|string|null  $date
     */
    function bn_date($date, bool $withTime = true): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        if (! $date instanceof \Carbon\CarbonInterface) {
            $date = \Carbon\Carbon::parse($date);
        }

        $date = $date->timezone(config('app.timezone', 'Asia/Dhaka'));

        static $months = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর', 10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];

        $day = bn_num((int) $date->format('j'));
        $month = $months[(int) $date->format('n')] ?? $date->format('M');
        $year = bn_num($date->format('Y'));

        $formatted = "{$day} {$month} {$year}";

        if ($withTime) {
            $hour = bn_num((int) $date->format('g'));
            $minute = bn_num($date->format('i'));
            $meridiem = $date->format('A') === 'AM' ? 'পূর্বাহ্ণ' : 'অপরাহ্ণ';
            $formatted .= ", {$hour}:{$minute} {$meridiem}";
        }

        return $formatted;
    }
}

if (! function_exists('bn_header_date')) {
    function bn_header_date(?\DateTimeInterface $date = null, string $timezone = 'Asia/Dhaka'): string
    {
        if ($date instanceof \DateTimeInterface) {
            $today = \DateTime::createFromInterface($date);
            $today->setTimezone(new \DateTimeZone($timezone));
        } else {
            $today = new \DateTime('now', new \DateTimeZone($timezone));
        }

        $currentYear = (int) $today->format('Y');
        $tz = new \DateTimeZone($timezone);

        $bnDigits = [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ];
        $bnWeekdays = [
            'Sunday' => 'রবিবার', 'Monday' => 'সোমবার', 'Tuesday' => 'মঙ্গলবার',
            'Wednesday' => 'বুধবার', 'Thursday' => 'বৃহস্পতিবার', 'Friday' => 'শুক্রবার',
            'Saturday' => 'শনিবার',
        ];
        $bnGregorianMonths = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর', 10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];
        $banglaMonths = [
            ['name' => 'পৌষ', 'start' => new \DateTime(($currentYear - 1).'-12-16', $tz), 'year' => $currentYear - 594],
            ['name' => 'মাঘ', 'start' => new \DateTime($currentYear.'-01-15', $tz), 'year' => $currentYear - 594],
            ['name' => 'ফাল্গুন', 'start' => new \DateTime($currentYear.'-02-14', $tz), 'year' => $currentYear - 594],
            ['name' => 'চৈত্র', 'start' => new \DateTime($currentYear.'-03-15', $tz), 'year' => $currentYear - 594],
            ['name' => 'বৈশাখ', 'start' => new \DateTime($currentYear.'-04-14', $tz), 'year' => $currentYear - 593],
            ['name' => 'জ্যৈষ্ঠ', 'start' => new \DateTime($currentYear.'-05-15', $tz), 'year' => $currentYear - 593],
            ['name' => 'আষাঢ়', 'start' => new \DateTime($currentYear.'-06-15', $tz), 'year' => $currentYear - 593],
            ['name' => 'শ্রাবণ', 'start' => new \DateTime($currentYear.'-07-16', $tz), 'year' => $currentYear - 593],
            ['name' => 'ভাদ্র', 'start' => new \DateTime($currentYear.'-08-16', $tz), 'year' => $currentYear - 593],
            ['name' => 'আশ্বিন', 'start' => new \DateTime($currentYear.'-09-16', $tz), 'year' => $currentYear - 593],
            ['name' => 'কার্তিক', 'start' => new \DateTime($currentYear.'-10-17', $tz), 'year' => $currentYear - 593],
            ['name' => 'অগ্রহায়ণ', 'start' => new \DateTime($currentYear.'-11-16', $tz), 'year' => $currentYear - 593],
            ['name' => 'পৌষ', 'start' => new \DateTime($currentYear.'-12-16', $tz), 'year' => $currentYear - 593],
        ];

        $banglaDate = $banglaMonths[0];
        foreach ($banglaMonths as $month) {
            if ($today >= $month['start']) {
                $banglaDate = $month;
            }
        }

        $banglaDay = $banglaDate['start']->diff($today)->days + 1;
        $formattedDate = $bnWeekdays[$today->format('l')]
            .', '.$today->format('j').' '.$bnGregorianMonths[(int) $today->format('n')]
            .', '.$today->format('Y').', '.$banglaDay.' '.$banglaDate['name']
            .', '.$banglaDate['year'];

        return strtr($formattedDate, $bnDigits);
    }
}

if (! function_exists('post_author_name')) {
    function post_author_name($post): string
    {
        if (!is_object($post)) {
            return '';
        }

        if ((int) ($post->admin_id ?? 0) > 0 && !empty($post->admin?->name)) {
            return (string) $post->admin->name;
        }

        if ((int) ($post->user_id ?? 0) > 0 && !empty($post->user?->name)) {
            return (string) $post->user->name;
        }

        return '';
    }
}

if (! function_exists('theme_color_value')) {
    function theme_color_value(?string $color, string $default = '#009135'): string
    {
        $color = trim((string) $color);
        if ($color === '') {
            return $default;
        }

        return str_starts_with($color, '#') ? $color : '#'.$color;
    }
}

if (! function_exists('theme_color_light')) {
    function theme_color_light(string $hex, float $factor = 0.12): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        $r = min(255, (int) round(hexdec(substr($hex, 0, 2)) + (255 * $factor)));
        $g = min(255, (int) round(hexdec(substr($hex, 2, 2)) + (255 * $factor)));
        $b = min(255, (int) round(hexdec(substr($hex, 4, 2)) + (255 * $factor)));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}

if (! function_exists('theme_site_colors')) {
    function theme_site_colors($gs = null): array
    {
        $theme = theme_color_value($gs->theme_color ?? null, '#009135');
        $footer = theme_color_value($gs->footer_color ?? null, '#006228');
        $copyright = theme_color_value($gs->copyright_color ?? null, '#004d1f');

        return [
            'theme' => $theme,
            'theme_light' => theme_color_light($theme),
            'footer' => $footer,
            'copyright' => $copyright,
            'ticker' => theme_color_value($gs->ticker_color ?? null, $theme),
            'video_section' => theme_color_value($gs->video_section_color ?? null, $theme),
            'map' => theme_color_value($gs->map_color ?? null, $theme),
            'menu_home' => theme_color_value($gs->menu_home_color ?? null, $theme),
            'mobile_menu_bg' => theme_color_value($gs->mobile_menu_bg_color ?? null, '#eff3f4'),
        ];
    }
}

if (! function_exists('site_ad_html')) {
    function site_ad_html($gs, string $key): string
    {
        return \App\Services\SiteAdService::render($gs, $key);
    }
}

if (! function_exists('convertUtf8')) {
    function convertUtf8( $value ) {
        return mb_detect_encoding($value, mb_detect_order(), true) === 'UTF-8' ? $value : mb_convert_encoding($value, 'UTF-8');
    }
}

if(!function_exists('d_logo')){
    function d_logo($lid){
        $header_footer_logo = App\Models\Language::find($lid)->logos;
        return $header_footer_logo;
    }
}


