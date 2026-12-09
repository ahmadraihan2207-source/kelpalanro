<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WebsiteMaintenanceMiddleware
{
    /**
     * Handle an incoming request when website maintenance mode is active.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->is('admin')
            || $request->is('admin/*')
            || $request->is('login')
            || $request->is('logout')
            || $request->is('up')
            || (Auth::check() && Auth::user()?->role === 'admin')
        ) {
            return $next($request);
        }

        if (! SiteSetting::isMaintenanceActive()) {
            return $next($request);
        }

        $settings = SiteSetting::getAllCached();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $settings['maintenance_message'] ?? 'Situs sedang dalam pemeliharaan.',
            ], 503);
        }

        return response()->view('maintenance', [
            'settings' => $settings,
        ], 503);
    }
}
