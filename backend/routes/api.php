<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductLocationController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - POS Toko Material Ci Ali
|--------------------------------------------------------------------------
|
| Semua route API didefinisikan di sini. Route dikelompokkan berdasarkan
| modul dan dilindungi oleh middleware autentikasi Sanctum.
|
*/

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'app' => 'POS Toko Material Ci Ali']);
});

// ─── Route Publik (tanpa autentikasi) ────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// ─── Route Terautentikasi (Sanctum) ──────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // ─── Inventory: Produk (semua pengguna terautentikasi) ───────────────────
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/barcode/{code}', [ProductController::class, 'findByBarcode']);
    Route::get('/products/{id}', [ProductController::class, 'show']);

    // ─── Inventory: Lokasi Produk (semua pengguna terautentikasi) ─────────────
    Route::get('/products/{productId}/location', [ProductLocationController::class, 'show']);
    Route::post('/products/{productId}/location', [ProductLocationController::class, 'store']);
    Route::put('/products/{productId}/location', [ProductLocationController::class, 'update']);

    // ─── POS: Transaksi (semua pengguna terautentikasi) ──────────────────────
    Route::post('/transactions', [TransactionController::class, 'store']);

    // ─── POS: Pelanggan (semua pengguna terautentikasi) ───────────────────────
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/{id}', [CustomerController::class, 'show']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::put('/customers/{id}', [CustomerController::class, 'update']);
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);
    Route::get('/customers/{id}/price-history', [CustomerController::class, 'priceHistory']);

    // ─── Route Owner Only ─────────────────────────────────────────────────────
    Route::middleware('role:owner')->group(function () {
        // Inventory: CRUD produk dan harga modal
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::put('/products/{id}/cost-price', [ProductController::class, 'updateCostPrice']);

        // POS: Approval transaksi
        Route::get('/transactions/pending', [TransactionController::class, 'indexPending']);
        Route::post('/transactions/approve-all', [TransactionController::class, 'approveAll']);

        // Analytics: Prediksi stok dan laporan harian
        Route::get('/analytics/stock-prediction', [AnalyticsController::class, 'stockPrediction']);
        Route::get('/analytics/daily-report', [AnalyticsController::class, 'dailyReport']);
    });
});
