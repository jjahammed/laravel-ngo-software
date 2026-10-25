<?php

namespace App\Http\Middleware;

use App\Support\DemoMode;
use Closure;
use Illuminate\Http\Request;

class DemoModeGuard
{
    protected array $allowedPostRoutes = [
        'admin.login',
        'admin.forgot.submit',
    ];

    protected array $blockedGetPatterns = [
        '/delete',
        '/destroy',
        '/bulkdelete',
        '/bulk-delete',
        '/bulk_delete',
        '/approve',
        '/reject',
        '/remove',
        '/clear',
        '/install',
        '/feedupdate',
        '/feed-update',
        '/impersonate',
        '/download-update',
        '/create-backup',
        '/backup/download',
        'license-check',
        'license/sync',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (! DemoMode::enabled() || ! $this->isAdminArea($request)) {
            return $next($request);
        }

        if ($this->isAllowedRequest($request)) {
            return $next($request);
        }

        return $this->blockedResponse($request);
    }

    protected function isAdminArea(Request $request): bool
    {
        return $request->is('admin', 'admin/*');
    }

    protected function isAllowedRequest(Request $request): bool
    {
        $method = strtoupper($request->method());

        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return ! $this->isDestructiveGet($request);
        }

        if ($method === 'POST' && $request->routeIs($this->allowedPostRoutes)) {
            return true;
        }

        return false;
    }

    protected function isDestructiveGet(Request $request): bool
    {
        $path = strtolower($request->path());

        foreach ($this->blockedGetPatterns as $pattern) {
            if (str_contains($path, $pattern)) {
                return true;
            }
        }

        return false;
    }

    protected function blockedResponse(Request $request)
    {
        $message = config('demo.popup_message', DemoMode::message());

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json(['errors' => [0 => $message]], 422);
        }

        return redirect()
            ->back()
            ->with('unsuccess', $message);
    }
}
