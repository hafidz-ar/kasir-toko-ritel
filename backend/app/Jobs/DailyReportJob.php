<?php

namespace App\Jobs;

use App\Services\DailyReportService;
use App\Services\TelegramNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DailyReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Kirim laporan harian (omset, profit, jumlah transaksi) ke Owner via Telegram.
     */
    public function handle(
        DailyReportService $dailyReportService,
        TelegramNotificationService $telegramService
    ): void {
        $tanggalHariIni = now()->toDateString();
        $laporan = $dailyReportService->getDailyReport($tanggalHariIni);

        $omsetFormatted  = number_format($laporan['total_omset'], 0, ',', '.');
        $profitFormatted = number_format($laporan['total_profit'], 0, ',', '.');

        $pesan = "📊 <b>Laporan Harian - {$laporan['date']}</b>\n\n"
            . "💰 Omset: Rp {$omsetFormatted}\n"
            . "📈 Profit: Rp {$profitFormatted}\n"
            . "🛒 Total Transaksi: {$laporan['total_transactions']}";

        $telegramService->send($pesan, 'daily_report');
    }
}
