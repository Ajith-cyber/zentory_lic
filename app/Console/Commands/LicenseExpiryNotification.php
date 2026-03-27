<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LicenseManager;
use App\Models\User;
use App\Mail\LicenseExpiryMail;
use Illuminate\Support\Facades\Mail;

class LicenseExpiryNotification extends Command
{
    protected $signature   = 'license:notify';
    protected $description = 'Send email notification if license is expiring soon';

    public function handle(): void
    {
        $daysLeft = LicenseManager::daysRemaining();

        // ── Only send on these specific days ──
        $notifyDays = [30, 15, 7,6, 1];

        if (!in_array($daysLeft, $notifyDays)) {
            $this->info("No notification needed. Days left: {$daysLeft}");
            return;
        }

        // ── Get all super admins ──
        $superAdmins = User::where('permissions->superuser', '1')
                           ->orWhere('permissions->superuser', 1)
                           ->get();

        if ($superAdmins->isEmpty()) {
            $this->error('No super admins found!');
            return;
        }

        // ── Send email to each super admin ──
        foreach ($superAdmins as $admin) {
            if ($admin->email) {
                Mail::to($admin->email)
                    ->send(new LicenseExpiryMail($daysLeft));

                $this->info("✅ Email sent to: {$admin->email}");
            }
        }

        $this->info("🔔 License expiry notification sent! Days left: {$daysLeft}");
    }
}
