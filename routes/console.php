<?php

use Illuminate\Support\Facades\Schedule;

// Auto-update status peminjaman terlambat + kirim reminder H-1
// Berjalan setiap hari kerja (Senin-Jumat) jam 07:00 WIB
Schedule::command('arsip:update-peminjaman')
    ->weekdays()
    ->at('07:00')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/peminjaman-scheduler.log'));
