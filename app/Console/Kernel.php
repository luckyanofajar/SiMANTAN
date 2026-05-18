<?php
// app/Console/Kernel.php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // 🔥 Jalankan setiap jam 8 pagi & 6 sore WIB
        $schedule->command('notifikasi:generate-reminder')
            ->dailyAt('08:00')
            ->timezone('Asia/Jakarta');

        $schedule->command('notifikasi:generate-reminder')
            ->dailyAt('18:00')
            ->timezone('Asia/Jakarta');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}