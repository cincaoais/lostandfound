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
        // Clean up expired OTPs every hour
        $schedule->command('otp:cleanup')
                 ->hourly()
                 ->withoutOverlapping()
                 ->runInBackground();

        
        // Clean up expired login attempts daily at 2 AM
        $schedule->command('auth:cleanup-login-attempts')
                 ->dailyAt('02:00')
                 ->withoutOverlapping()
                 ->runInBackground();
        // Alternative schedules you can use:
        // $schedule->command('otp:cleanup')->everyTenMinutes();  // Every 10 minutes
        // $schedule->command('otp:cleanup')->daily();           // Once daily
        // $schedule->command('otp:cleanup')->twiceDaily(1, 13); // 1 AM and 1 PM
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}