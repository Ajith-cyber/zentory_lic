<?php

/*
|══════════════════════════════════════════════════════════
|  🔑 LICENSE KEY GENERATOR
|  YOUR COMPANY INTERNAL TOOL
|  Run this to generate keys for clients
|══════════════════════════════════════════════════════════
*/

// ─────────────────────────────────────────
// ⚙️ LOAD LARAVEL (to get APP_KEY)
// ─────────────────────────────────────────
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// ═════════════════════════════════════════
// 🔑 LICENSE KEY GENERATOR FUNCTION
// ═════════════════════════════════════════
function generateLicenseKey(
    string $clientId,
    string $plan,
    string $expiryDate
): string {
    // Get APP_KEY from Laravel config
    $secret = config('app.key');

    // Create HMAC hash (tamper protection)
    $hash = hash_hmac(
        'sha256',
        "{$clientId}|{$plan}|{$expiryDate}",
        $secret
    );

    // Combine all parts
    $raw = "{$clientId}|{$plan}|{$expiryDate}|{$hash}";

    // Base64 encode → this is the final key
    return base64_encode($raw);
}

// ═════════════════════════════════════════
// 📋 DEFINE YOUR CLIENT DETAILS HERE
// Change these for each client!
// ═════════════════════════════════════════
$clientId   = 'CLIENT002';        // Unique client ID
$plan       = 'trial';         // standard / premium / enterprise
$expiryDate = '2026-05-27';       // YYYY-MM-DD format (1 year from today)

// ═════════════════════════════════════════
// 🚀 GENERATE THE KEY
// ═════════════════════════════════════════
$licenseKey = generateLicenseKey($clientId, $plan, $expiryDate);

// ═════════════════════════════════════════
// 📤 OUTPUT
// ═════════════════════════════════════════
echo "\n";
echo "══════════════════════════════════════════\n";
echo "  🔑 LICENSE KEY GENERATED\n";
echo "══════════════════════════════════════════\n";
echo "  Client ID   : {$clientId}\n";
echo "  Plan        : {$plan}\n";
echo "  Expiry Date : {$expiryDate}\n";
echo "──────────────────────────────────────────\n";
echo "  LICENSE KEY :\n\n";
echo "  {$licenseKey}\n\n";
echo "──────────────────────────────────────────\n";
echo "  ⚠️  Send this key to client ONLY!\n";
echo "  ⚠️  Keep this script private!\n";
echo "══════════════════════════════════════════\n\n";