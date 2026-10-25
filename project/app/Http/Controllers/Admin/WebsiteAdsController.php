<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use App\Models\Language;
use App\Services\SiteAdService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class WebsiteAdsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $data = GeneralSettings::findOrFail(1);
        $slots = config('site_ad_slots', []);
        $meta = SiteAdService::meta($data);

        return view('admin.website-ads.index', compact('data', 'slots', 'meta'));
    }

    public function update(Request $request)
    {
        $gs = GeneralSettings::findOrFail(1);
        $slots = config('site_ad_slots', []);
        $meta = SiteAdService::meta($gs);
        $input = [];

        foreach ($slots as $key => $slot) {
            $field = $slot['field'] ?? $key;
            $input[$field] = $request->input("codes.{$key}", '');

            if ($slot['code_only'] ?? false) {
                $meta[$key]['code_enabled'] = $request->boolean("code_enabled.{$key}");
                continue;
            }

            $type = $request->input("types.{$key}", 'code') === 'image' ? 'image' : 'code';
            $meta[$key]['type'] = $type;
            $meta[$key]['link'] = $request->input("links.{$key}");
            $meta[$key]['code_enabled'] = $request->boolean("code_enabled.{$key}");
            $meta[$key]['image_enabled'] = $request->boolean("image_enabled.{$key}");

            if ($request->hasFile("images.{$key}")) {
                $validator = Validator::make(
                    [$key => $request->file("images.{$key}")],
                    [$key => 'image|mimes:jpeg,jpg,png,gif,webp,svg|max:4096']
                );

                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
                }

                $file = $request->file("images.{$key}");
                $dir = base_path('../assets/images/site-ads');
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $name = $key.'_'.time().'.'.$file->getClientOriginalExtension();
                $file->move($dir, $name);

                if (!empty($meta[$key]['image'])) {
                    @unlink($dir.DIRECTORY_SEPARATOR.$meta[$key]['image']);
                }

                $meta[$key]['image'] = $name;
            }

            if ($type === 'code' && empty(trim((string) $input[$field]))) {
                $input[$field] = '';
            }
        }

        $input['ad_slots_meta'] = json_encode($meta, JSON_UNESCAPED_UNICODE);
        $gs->update($input);

        foreach (Language::pluck('id') as $langId) {
            Cache::forget('app_view_shared_'.$langId);
        }

        return response()->json(__('Ads updated successfully.'));
    }
}
