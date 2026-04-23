<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class StockPredictionService
{
    /**
     * Jumlah hari ke belakang untuk menghitung rata-rata penjualan.
     */
    private const PERIODE_HARI = 14;

    /**
     * Hitung rata-rata penjualan per hari untuk satu produk
     * berdasarkan data transaksi 14 hari terakhir.
     *
     * @param  int  $productId
     * @return float
     */
    public function calculateDailySalesAverage(int $productId): float
    {
        $tanggalMulai = now()->subDays(self::PERIODE_HARI)->startOfDay();

        // Jumlah total unit terjual dalam 14 hari terakhir
        $totalTerjual = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.product_id', $productId)
            ->where('transactions.status', 'approved')
            ->where('transactions.transaction_date', '>=', $tanggalMulai->toDateString())
            ->sum('transaction_items.quantity');

        return (float) ($totalTerjual / self::PERIODE_HARI);
    }

    /**
     * Estimasi sisa hari stok berdasarkan rata-rata penjualan harian.
     *
     * @param  int    $stok          Stok saat ini
     * @param  float  $rataRataHarian Rata-rata penjualan per hari
     * @return int|string            Jumlah hari atau "Tidak Terhitung" jika rata-rata = 0
     */
    public function estimateRemainingDays(int $stok, float $rataRataHarian): int|string
    {
        if ($rataRataHarian == 0) {
            return 'Tidak Terhitung';
        }

        return (int) floor($stok / $rataRataHarian);
    }

    /**
     * Ambil prediksi stok untuk semua produk.
     *
     * Setiap item hasil berisi:
     * - product_id
     * - product_name
     * - current_stock
     * - daily_sales_average
     * - estimated_remaining_days (int atau "Tidak Terhitung")
     * - is_critical (true jika stok <= stock_min_threshold)
     *
     * @return array
     */
    public function getStockPredictions(): array
    {
        $produkList = Product::all();
        $hasil = [];

        foreach ($produkList as $produk) {
            $rataRataHarian = $this->calculateDailySalesAverage($produk->id);
            $estimasiHari   = $this->estimateRemainingDays($produk->stock, $rataRataHarian);

            $hasil[] = [
                'product_id'              => $produk->id,
                'product_name'            => $produk->name,
                'current_stock'           => $produk->stock,
                'daily_sales_average'     => round($rataRataHarian, 2),
                'estimated_remaining_days' => $estimasiHari,
                'is_critical'             => $produk->isStockCritical(),
            ];
        }

        return $hasil;
    }
}
