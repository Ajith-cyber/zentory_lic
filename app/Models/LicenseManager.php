<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class LicenseManager extends Model
{
    // ─────────────────────────────────────────
    // Table name
    // ─────────────────────────────────────────
    protected $table = 'license_manager';

    // ─────────────────────────────────────────
    // These fields can be saved to DB
    // ─────────────────────────────────────────
    protected $fillable = [
        'license_key',
        'client_id',
        'activated_at',
        'expires_at',
        'is_active',
        'plan',
    ];

    // ─────────────────────────────────────────
    // Treat these fields as dates
    // ─────────────────────────────────────────
    protected $casts = [
        'activated_at' => 'datetime',
        'expires_at'   => 'datetime',
        'is_active'    => 'boolean',
    ];

    // ═════════════════════════════════════════
    // 🔐 ENCRYPT license key before saving
    // ═════════════════════════════════════════
    public function setLicenseKeyAttribute($value)
    {
        $this->attributes['license_key'] = Crypt::encryptString($value);
    }

    // ═════════════════════════════════════════
    // 🔓 DECRYPT license key when reading
    // ═════════════════════════════════════════
    public function getLicenseKeyAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null; // If decryption fails return null
        }
    }

    // ═════════════════════════════════════════
    // ✅ CHECK: Is license currently active?
    // ═════════════════════════════════════════
    public static function isLicenseActive(): bool
    {
        $license = self::latest()->first();

        // No license found in DB
        if (!$license) {
            return false;
        }

        // License is marked inactive
        if (!$license->is_active) {
            return false;
        }

        // License has expired
        if ($license->expires_at && Carbon::now()->gt($license->expires_at)) {
            return false;
        }

        return true;
    }

    // ═════════════════════════════════════════
    // ⏳ GET: How many days left?
    // ═════════════════════════════════════════
    public static function daysRemaining(): int
    {
        $license = self::latest()->first();

        if (!$license || !$license->expires_at) {
            return 0;
        }

        $days = Carbon::now()->diffInDays($license->expires_at, false);

        return max(0, (int) $days); // Never return negative
    }

    // ═════════════════════════════════════════
    // ⚠️ CHECK: Is license expiring soon?
    //    Returns true if less than 30 days left
    // ═════════════════════════════════════════
    public static function isExpiringSoon(): bool
    {
        $days = self::daysRemaining();
        return $days > 0 && $days <= 30;
    }

    // ═════════════════════════════════════════
    // ❌ CHECK: Is license fully expired?
    // ═════════════════════════════════════════
    public static function isExpired(): bool
    {
        $license = self::latest()->first();

        if (!$license || !$license->expires_at) {
            return true;
        }

        return Carbon::now()->gt($license->expires_at);
    }

    // ═════════════════════════════════════════
    // 📋 GET: Current license details
    // ═════════════════════════════════════════
    public static function currentLicense()
    {
        return self::latest()->first();
    }

    // ═════════════════════════════════════════
    // 🔑 VALIDATE & DECODE a license key
    //    Key format: BASE64(clientId|plan|expiryDate|secretHash)
    // ═════════════════════════════════════════
    public static function decodeLicenseKey(string $rawKey): array|false
    {
        try {
            // Step 1: Remove spaces (in case user copy-pasted with spaces)
            $rawKey = trim(str_replace(' ', '', $rawKey));

            // Step 2: Base64 decode
            $decoded = base64_decode($rawKey, true);
            if (!$decoded) return false;

            // Step 3: Split by pipe "|"
            $parts = explode('|', $decoded);
            if (count($parts) !== 4) return false;

            [$clientId, $plan, $expiryDate, $hash] = $parts;

            // Step 4: Verify the hash (tamper check)
            $secret    = config('app.key'); // Uses your Laravel APP_KEY
            $expected  = hash_hmac('sha256', "{$clientId}|{$plan}|{$expiryDate}", $secret);

            if (!hash_equals($expected, $hash)) {
                return false; // Key is tampered or fake!
            }

            // Step 5: Return decoded data
            return [
                'client_id'  => $clientId,
                'plan'       => $plan,
                'expires_at' => Carbon::parse($expiryDate),
            ];

        } catch (\Exception $e) {
            return false;
        }
    }
}
