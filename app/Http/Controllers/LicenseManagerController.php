<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LicenseManager;
use Carbon\Carbon;

class LicenseManagerController extends Controller
{
    // ═════════════════════════════════════════
    // 📋 SHOW License Settings Page
    //    Only Super Admin can access this
    // ═════════════════════════════════════════
    public function index()
    {
        // Block non-super-admins
        if (!auth()->user() || !auth()->user()->isSuperUser()) {
            return redirect()->route('home')
                ->with('error', 'You do not have permission to access this page.');
        }

        $license      = LicenseManager::currentLicense();
        $daysLeft     = LicenseManager::daysRemaining();
        $isActive     = LicenseManager::isLicenseActive();
        $isExpired    = LicenseManager::isExpired();
        $expiringSoon = LicenseManager::isExpiringSoon();

        return view('license.index', compact(
            'license',
            'daysLeft',
            'isActive',
            'isExpired',
            'expiringSoon'
        ));
    }

    // ═════════════════════════════════════════
    // 💾 SAVE / ACTIVATE License Key
    //    Called when Super Admin submits the form
    // ═════════════════════════════════════════
    public function store(Request $request)
    {
        // Block non-super-admins
        if (!auth()->user() || !auth()->user()->isSuperUser()) {
            return redirect()->route('home')
                ->with('error', 'Unauthorized.');
        }

        // Validate the input
        $request->validate([
            'license_key' => 'required|string|min:10',
        ]);

        $rawKey = trim($request->input('license_key'));

        // ── Decode & verify the license key ──
        $decoded = LicenseManager::decodeLicenseKey($rawKey);

        if (!$decoded) {
            return redirect()->back()
                ->with('error', '❌ Invalid license key! Please check and try again.');
        }

        // ── Check if key is already expired ──
        if (Carbon::now()->gt($decoded['expires_at'])) {
            return redirect()->back()
                ->with('error', '❌ This license key has already expired!');
        }

        // ── Deactivate any old license first ──
        LicenseManager::query()->update(['is_active' => false]);

        // ── Save the new license ──
        LicenseManager::create([
            'license_key'  => $rawKey,
            'client_id'    => $decoded['client_id'],
            'plan'         => $decoded['plan'],
            'activated_at' => Carbon::now(),
            'expires_at'   => $decoded['expires_at'],
            'is_active'    => true,
        ]);

        return redirect()->route('license.index')
            ->with('success', '✅ License activated successfully! Valid until ' . $decoded['expires_at']->format('d M Y'));
    }

    // ═════════════════════════════════════════
    // 🗑️ DEACTIVATE License (emergency use)
    // ═════════════════════════════════════════
    public function deactivate()
    {
        if (!auth()->user() || !auth()->user()->isSuperUser()) {
            return redirect()->route('home')
                ->with('error', 'Unauthorized.');
        }

        LicenseManager::query()->update(['is_active' => false]);

        return redirect()->route('license.index')
            ->with('success', '⚠️ License has been deactivated.');
    }
}
