<?php

namespace App\Console;

use App\Jobs\HandleAuthorizePayments;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        if (env('APP_ENV') == "production") {
            $schedule->command('followJourney:run')->everyThirtyMinutes();
            $schedule->command('schedule:campaigns')->everyFiveMinutes();
        }

        if (env('APP_ENV') == "local") {
            $schedule->command('followJourney:run')->everyMinute();
            $schedule->command('schedule:campaigns')->everyMinute();
        }

        $schedule->command('notification:run')->dailyAt('07:00');
        $schedule->command('presence-consultation:run')->everyFiveMinutes();
        $schedule->command('agenda_confirmation:cron')->cron('0 7-22 * * *');

        $schedule->job(new HandleAuthorizePayments)->cron('0 8 * * *');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
