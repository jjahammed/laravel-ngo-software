<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeviceDetector
{
    public const DESKTOP_COOKIE = 'site_view_desktop';

    public function handle(Request $request, Closure $next): Response
    {
        // Mobile view auto-redirect removed.
        return $next($request);
    }
}
