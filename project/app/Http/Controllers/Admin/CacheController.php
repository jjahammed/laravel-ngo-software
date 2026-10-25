<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Artisan;

class CacheController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function clear()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect()
            ->back()
            ->with('cache_cleared_success', true)
            ->with('cache_cleared_items', [
                __('Application Cache'),
                __('Configuration Cache'),
                __('Route Cache'),
                __('View Cache'),
            ])
            ->with('cache_cleared_at', now()->format('d M Y, h:i A'))
            ->with('success', __('Cache cleared successfully!'));
    }
}
