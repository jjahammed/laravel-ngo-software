<?php

namespace App\Providers;

use App\Models\Font;
use App\Models\GeneralSettings;
use App\Models\Language;
use App\Models\Page;
use App\Models\SocialLink;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(Kernel $kernel): void
    {
        view()->composer('ngo.*', function ($view) {
            static $ngoShared = null;
            if ($ngoShared === null) {
                try {
                    $ngoShared = \App\Models\Ngo\NgoSetting::current();
                } catch (\Throwable) {
                    $ngoShared = new \App\Models\Ngo\NgoSetting();
                }
            }
            $view->with('ngoSettings', $ngoShared);
        });

        view()->composer('*', function ($view) {
            static $adminShared = null;
            static $sharedByLang = [];

            $name = (string) ($view->getName() ?? '');
            $isFrontend = \Illuminate\Support\Str::is(
                ['layouts.front', 'layouts.front.*', 'layouts.mobile', 'layouts.mobile.*', 'mobile.*', 'frontend.*', 'partial.front.*', 'front.*'],
                $name
            );

            if ($isFrontend) {
                $langId = Session::has('language')
                    ? (int) Session::get('language')
                    : (int) Cache::remember('default_language_id', 3600, function () {
                        return Language::where('is_default', 1)->value('id') ?? 1;
                    });

                if (!isset($sharedByLang[$langId])) {
                    $sharedByLang[$langId] = Cache::remember('app_view_shared_'.$langId, 1800, function () use ($langId) {
                        $gs = GeneralSettings::find(1);

                        return [
                            'gs' => $gs,
                            'seo' => DB::table('seotools')->first(),
                            'categories' => collect(),
                            'social_links' => SocialLink::orderBy('id', 'desc')->get(),
                            'top_views' => collect(),
                            'tags' => isset($gs->tags) ? explode(',', $gs->tags) : [],
                            'default_language' => Language::where('is_default', 1)->first(),
                            'default_font' => Font::where('is_default', 1)->first(),
                            'languages' => Language::where('is_default', 1)->get(),
                            'footer_menus' => Page::where('placement', 'footer')
                                ->where('status', 1)
                                ->where('language_id', $langId)
                                ->get(),
                            'isDemoMode' => (bool) ($gs->is_demo_mode ?? false),
                        ];
                    });
                }

                $view->with($sharedByLang[$langId]);
                $view->with('isDemoMode', $sharedByLang[$langId]['isDemoMode'] ?? false);

                return;
            }

            if ($adminShared === null) {
                $gs = GeneralSettings::find(1);
                $adminShared = [
                    'gs' => $gs,
                    'seo' => DB::table('seotools')->first(),
                    'isDemoMode' => (bool) ($gs->is_demo_mode ?? false),
                ];
            }

            $view->with($adminShared);
        });

        try {
            \App\Services\WebPushSettings::apply();
        } catch (\Throwable $e) {
        }
    }
}
