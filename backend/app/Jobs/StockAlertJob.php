<?php

namespace App\Jobs;

use App\Services\StockPredictionService;
use App\Services\TelegramNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StockAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Kirim alert stok kritis ke Owner via Telegram.
     * Jika tidak ada produk kritis, tidak ada pesan yang dikirim.
     */
    public function handle(
        StockPredictionService $stockPredictionService,
        TelegramNotificationService $telegramService
    ): void {
        $prediksi = $stockPredictionService->getStockPredictions();

        // Filter hanya produk kritis
        $produkKritis = array_filter($prediksi, fn ($item) => $item['is_critical']);

        if (empty($produkKritis)) {
            // Tidak ada produk kritis — tidak perlu kirim notifikasi
            return;
        }

        $daftarProduk = '';
        foreach ($produkKritis as $item) {
            $daftarProduk .= "- {$item['product_name']}: {$item['current_stock']} tersisa\n";
        }

        $pesan = "⚠️ <b>Alert Stok Kritis</b>\n\n"
            . "Produk berikut perlu segera direstok:\n"
            . $daftarProduk;

        $telegramService->send(trim($pesan), 'stock_alert');
    }
}
