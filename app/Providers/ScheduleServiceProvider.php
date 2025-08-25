<?php

namespace App\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class ScheduleServiceProvider extends ServiceProvider
{
    public function boot(Schedule $schedule): void
    {
        // Jadwalkan command kamu di sini
        $schedule->command('reminder:whatsapp')->everyMinute();
    }
}

