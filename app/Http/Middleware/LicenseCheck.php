<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\LicenseManager;
use Symfony\Component\HttpFoundation\Response;

class LicenseCheck
{
    // ═════════════════════════════════════════
    // These routes are ALWAYS allowed
    // Even if license expired
    // ═════════════════════════════════════════
    protected array $allowedRoutes = [
    // License routes
    'license.index',
    'license.store',
    'license.expired',
    'license.deactivate',

    // Auth routes - ALWAYS allow
    'login',
    'logout',
    'auth.login',
    'auth.logout',
    ];


    public function handle(Request $request, Closure $next): Response
 {
    // ── 1. Always allow login/logout/license routes ──
    if ($this->isAllowedRoute($request)) {
        return $next($request);
    }

    // ── 2. Always allow login page URL directly ──
    if ($request->is('login') || $request->is('*/login')) {
        return $next($request);
    }

    // ── 3. If not logged in → let auth middleware handle ──
    if (!auth()->check()) {
        return $next($request);
    }

    // ── 4. Super Admin special handling ──
    if (auth()->user()->isSuperUser()) {
        if (LicenseManager::isExpired() || !LicenseManager::isLicenseActive()) {
            // Super admin can ONLY go to license page
            if ($request->routeIs('license.*')) {
                return $next($request);
            }
            return redirect()->route('license.index')
                ->with('error', '⚠️ License expired! Please activate a new license.');
        }
        return $next($request);
    }

    // ── 5. Regular users — check license ──
    if (!LicenseManager::currentLicense()) {
        return redirect()->route('license.expired')
            ->with('message', 'No license found. Contact your administrator.');
    }

    if (LicenseManager::isExpired()) {
        return redirect()->route('license.expired')
            ->with('message', 'License expired. Contact your administrator.');
    }

    if (!LicenseManager::isLicenseActive()) {
        return redirect()->route('license.expired')
            ->with('message', 'License inactive. Contact your administrator.');
    }

    // ── 6. All good! ──
    return $next($request);
 }

   

    // ═════════════════════════════════════════
    // Check if current route is in allowed list
    // ═════════════════════════════════════════
    private function isAllowedRoute(Request $request): bool
    {
        foreach ($this->allowedRoutes as $route) {
            if ($request->routeIs($route)) {
                return true;
            }
        }
        return false;
    }
}
