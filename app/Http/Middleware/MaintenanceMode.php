<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if maintenance mode is active
        $maintenanceMode = Cache::get('maintenance_mode', false);

        if (!$maintenanceMode) {
            return $next($request);
        }

        // Allow if user is admin
        if (auth()->check() && auth()->user()->hasRole('admin')) {
            return $next($request);
        }

        // Check if IP is whitelisted
        $whitelistedIps = Cache::get('maintenance_whitelist_ips', []);
        if (in_array($request->ip(), $whitelistedIps)) {
            return $next($request);
        }

        // Allow access to maintenance page itself
        if ($request->routeIs('admin.pengaturan.maintenance')) {
            return $next($request);
        }

        // Allow access to login route (but show maintenance message)
        if ($request->routeIs('login') || $request->routeIs('logout')) {
            return $next($request);
        }

        // Get maintenance message
        $message = Cache::get('maintenance_message', 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.');

        // Return maintenance view
        return response()->view('errors.maintenance', ['message' => $message], 503);
    }
}
