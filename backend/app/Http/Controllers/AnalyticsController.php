<?php

namespace App\Http\Controllers;

use App\Services\DailyReportService;
use App\Services\StockPredictionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        private StockPredictionService $stockPredictionService,
        private DailyReportService $dailyReportService,
    ) {}

    /**
     * Ambil prediksi stok semua produk (Owner only).
     *
     * Mengembalikan daftar produk beserta estimasi sisa hari stok
     * berdasarkan rata-rata penjualan 14 hari terakhir.
     */
    public function stockPrediction(Request $request): JsonResponse
    {
        $prediksi = $this->stockPredictionService->getStockPredictions();

        return response()->json([
            'data' => $prediksi,
        ], 200);
    }

    /**
     * Ambil laporan harian (Owner only).
     *
     * Mengembalikan omset, profit, dan jumlah transaksi untuk tanggal tertentu.
     * Gunakan query param `?date=YYYY-MM-DD` untuk tanggal spesifik,
     * atau biarkan kosong untuk laporan hari ini.
     */
    public function dailyReport(Request $request): JsonResponse
    {
        $tanggal = $request->query('date', now()->toDateString());

        // Validasi format tanggal
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return response()->json([
                'message' => 'Format tanggal tidak valid. Gunakan format YYYY-MM-DD.',
            ], 422);
        }

        $laporan = $this->dailyReportService->getDailyReport($tanggal);

        return response()->json([
            'data' => $laporan,
        ], 200);
    }
}
