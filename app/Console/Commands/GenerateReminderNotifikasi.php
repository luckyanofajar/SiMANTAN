<?php
// app/Console/Commands/GenerateReminderNotifikasi.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotifikasiService;

class GenerateReminderNotifikasi extends Command
{
    protected $signature = 'notifikasi:generate-reminder';
    protected $description = 'Generate notifikasi reminder pengembalian untuk semua penyewaan aktif';

    public function handle(NotifikasiService $service): int
    {
        $this->info('🔄 Generating reminder notifications...');
        
        $service->generateReminder();
        
        $this->info('✅ Notifikasi reminder berhasil dibuat!');
        return Command::SUCCESS;
    }
}