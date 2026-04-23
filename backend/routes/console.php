<?php

use App\Jobs\DailyReportJob;
use App\Jobs\StockAlertJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Tampilkan kutipan inspiratif')->hourly();

/*
|--------------------------------------------------------------------------
| Jadwal Notifikasi Malam Hari
|--------------------------------------------------------------------------
|
| DailyReportJob dan StockAlertJob dijadwalkan berjalan setiap malam
| pukul 21:00 (jam 9 malam) untuk mengirim laporan harian dan
| alert stok kritis ke Owner via Telegram Bot.
|
*/

// Kirim laporan harian (omset, profit, jumlah transaksi) setiap malam pukul 21:00
Schedule::job(new DailyReportJob())->dailyAt('21:00')
    ->name('daily-report-job')
    ->withoutOverlapping();

// Kirim alert stok kritis setiap malam pukul 21:00
Schedule::job(new StockAlertJob())->dailyAt('21:00')
    ->name('stock-alert-job')
    ->withoutOverlapping();
