<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
   protected function schedule(Schedule $schedule)
    {
        // $schedule->command('send:email-cron')->everyMinute(); 
        // $schedule->command('app:send-daily-report')->everyMinute(); 
        $schedule->command('app:send-daily-report')->dailyAt('19:00'); // Shaam 6 bajay
        // $schedule->command('send:email-cron')->dailyAt('10:00'); // Subha 10 bajay
        // $schedule->command('send:email-cron')->dailyAt('18:00'); // Shaam 6 bajay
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
