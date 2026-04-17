<?php

namespace App\Console\Commands;

use App\Models\SoftwareInventory;
use App\Mail\SoftwareExpirationAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

/**
 * This command checks all software licenses and sends expiration alerts
 * Run with: php artisan software:send-expiration-alerts
 */
class SendSoftwareExpirationAlerts extends Command
{
    // Command name (what you type to run it)
    protected $signature = 'software:send-expiration-alerts';

    // Command description (shows up in help)
    protected $description = 'Send software license expiration alerts to team members';

    /**
     * The main function that runs when the command is executed
     */
    public function handle()
    {
        // Print a message to console
        $this->info('Checking for software licenses expiring soon...');

        // List of all email addresses to send alerts to
        $recipients = [
            'mbwala@contecglobal.com',
            'zawjifatima@gmail.com',
            'dpal@contecglobal.com',
            'czmba@contecglobal.com',
            'emeka.otu@contecglobal.com',
            'nwilliams@contecglobal.com',
            'szakariah@contecglobal.com',
            'amit.kumar@contecglobal.com',
            'dsingh@contecglobal.com',
            'mbajpai@contecglobal.com',
            'idetukudo@contecglobal.com',
        ];

        // ========== CHECK FOR EXPIRED LICENSES ==========
        // Get all licenses where renewal_date is in the past
        $expiredSoftware = SoftwareInventory::where('renewal_date', '<', Carbon::now()->toDateString())
            ->where('status', '!=', 'expired')  // Don't alert if already marked as expired
            ->get();

        // Send email to each recipient for each expired license
        foreach ($expiredSoftware as $software) {
            foreach ($recipients as $recipient) {
                // Queue the email (it won't send immediately, but will be processed later)
                Mail::to($recipient)->send(new SoftwareExpirationAlert($software, 'expired'));
            }
            // Update the software status to 'expired'
            $software->update(['status' => 'expired']);
            // Print to console in red/warning color
            $this->warn("✗ EXPIRED: {$software->software->name} - License expired on {$software->renewal_date}");
        }

        // ========== CHECK FOR 1 DAY REMAINING ==========
        // Get licenses that expire exactly tomorrow
        $oneDay = Carbon::now()->addDay()->toDateString();
        $oneDaySoftware = SoftwareInventory::whereDate('renewal_date', $oneDay)
            ->where('status', '!=', 'expired')
            ->get();

        foreach ($oneDaySoftware as $software) {
            foreach ($recipients as $recipient) {
                Mail::to($recipient)->send(new SoftwareExpirationAlert($software, '1_day'));
            }
            $this->warn("⚠️  1 DAY: {$software->software->name} - Expires on {$software->renewal_date}");
        }

        // ========== CHECK FOR 7 DAYS REMAINING ==========
        // Get licenses that expire in exactly 7 days
        $sevenDaysLater = Carbon::now()->addDays(7)->toDateString();
        $sevenDaysSoftware = SoftwareInventory::whereDate('renewal_date', $sevenDaysLater)
            ->where('status', '!=', 'expired')
            ->get();

        foreach ($sevenDaysSoftware as $software) {
            foreach ($recipients as $recipient) {
                Mail::to($recipient)->send(new SoftwareExpirationAlert($software, '7_days'));
            }
            $this->info("⏱️  7 DAYS: {$software->software->name} - Expires on {$software->renewal_date}");
        }

        // ========== CHECK FOR 15 DAYS REMAINING ==========
        // Get licenses that expire in exactly 15 days
        $fifteenDaysLater = Carbon::now()->addDays(15)->toDateString();
        $fifteenDaysSoftware = SoftwareInventory::whereDate('renewal_date', $fifteenDaysLater)
            ->where('status', '!=', 'expired')
            ->get();

        foreach ($fifteenDaysSoftware as $software) {
            foreach ($recipients as $recipient) {
                Mail::to($recipient)->send(new SoftwareExpirationAlert($software, '15_days'));
            }
            $this->info("ℹ️  15 DAYS: {$software->software->name} - Expires on {$software->renewal_date}");
        }

        // ========== CHECK FOR 30 DAYS REMAINING ==========
        // Get licenses that expire in exactly 30 days
        $thirtyDaysLater = Carbon::now()->addDays(30)->toDateString();
        $thirtySoftware = SoftwareInventory::whereDate('renewal_date', $thirtyDaysLater)
            ->where('status', '!=', 'expired')
            ->get();

        foreach ($thirtySoftware as $software) {
            foreach ($recipients as $recipient) {
                Mail::to($recipient)->send(new SoftwareExpirationAlert($software, '30_days'));
            }
            $this->info("ℹ️  30 DAYS: {$software->software->name} - Expires on {$software->renewal_date}");
        }

        // Count total alerts sent
        $totalCount = $expiredSoftware->count() + $oneDaySoftware->count() + $sevenDaysSoftware->count() 
                    + $fifteenDaysSoftware->count() + $thirtySoftware->count();

        $this->info("✓ Alerts sent for {$totalCount} software licenses.");
    }
}