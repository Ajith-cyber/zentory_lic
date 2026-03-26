<?php

namespace App\Http\Middleware;

use Closure;
use App\Services\LicenseService;

class CheckLicense
{
    public function handle($request, Closure $next)
    {
        $licenseService = new LicenseService();

        if (!$licenseService->isValid()) {

            return response()
                ->view('license.expired');
        }

        return $next($request);
    }
}