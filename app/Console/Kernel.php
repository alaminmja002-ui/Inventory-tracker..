<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */

   protected function schedule(Schedule $schedule): void
{
    // Run the software expiration alerts every day at 8:00 AM
    $schedule->command('software:send-expiration-alerts')
        ->dailyAt('10:19')  // Runs at 8:00 AM every day
        ->name('software-expiration-alerts')  // Give it a name
        ->onSuccess(function () {
            // This runs if the command succeeds
            \Log::info('Software expiration alerts sent successfully');
        })
        ->onFailure(function () {
            // This runs if there's an error
            \Log::error('Software expiration alerts failed');
        });
}
    
    
    
    
    /**
     * 
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
