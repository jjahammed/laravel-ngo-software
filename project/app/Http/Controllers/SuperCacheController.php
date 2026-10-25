<?php

namespace App\Http\Controllers;

use Artisan;
use Carbon\Carbon;

class SuperCacheController extends Controller
{
    public function clear()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return view('super.cache-cleared', [
            'cleared' => [
                __('Application Cache'),
                __('Configuration Cache'),
                __('Route Cache'),
                __('View Cache'),
            ],
            'clearedAt' => Carbon::now()->format('d M Y, h:i A'),
        ]);
    }
}
