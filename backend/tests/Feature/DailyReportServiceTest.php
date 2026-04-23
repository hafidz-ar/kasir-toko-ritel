<?php

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Services\DailyReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new DailyReportService();
    $this->owner = User::factory()->create(['role' => 'owner']);
});

test('getDailyReport menghitung omset dan profit dengan benar', function () {
    $tanggal = '2024-01-15';

    $produk = Product::factory()->create([
        'cost_price' => 50000,
        'min_price'  => 55000,
        'stock'      => 100,
    ]);

    $transaksi = Transaction::factory()->create([
        'user_id'          => $this->owner->id,
        'status'           => 'approved',
        'transaction_date' => $tanggal,
        'total_amount'     => 60000,
        'discount_amount'  => 0,
        'final_amount'     => 60000,
    ]);

    // Profit = (60000 - 55000) * 1 = 5000
    TransactionItem::factory()->create([
        'transaction_id' => $transaksi->id,
        'product_id'     => $produk->id,
        'quantity'       => 1,
        'selling_price'  => 60000,
        'min_price'      => 55000,
        'subtotal'       => 60000,
    ]);

    $laporan = $this->service->getDailyReport($tanggal);

    expect($laporan['date'])->toBe($tanggal)
        ->and($laporan['total_omset'])->toBe(60000.0)
        ->and($laporan['total_profit'])->toBe(5000.0)
        ->and($laporan['total_transactions'])->toBe(1);
});

test('getDailyReport hanya menghitung transaksi approved', function () {
    $tanggal = '2024-01-15';

    $produk = Product::factory()->create();

    // Transaksi pending (tidak dihitung)
    $transaksiPending = Transaction::factory()->create([
        'user_id'          => $this->owner->id,
        'status'           => 'pending',
        'transaction_date' => $tanggal,
        'final_amount'     => 50000,
    ]);

    TransactionItem::factory()->create([
        'transaction_id' => $transaksiPending->id,
        'product_id'     => $produk->id,
        'quantity'       => 1,
        'selling_price'  => 50000,
        'min_price'      => 45000,
        'subtotal'       => 50000,
    ]);

    // Transaksi approved (dihitung)
    $transaksiApproved = Transaction::factory()->create([
        'user_id'          => $this->owner->id,
        'status'           => 'approved',
        'transaction_date' => $tanggal,
        'final_amount'     => 70000,
    ]);

    TransactionItem::factory()->create([
        'transaction_id' => $transaksiApproved->id,
        'product_id'     => $produk->id,
        'quantity'       => 1,
        'selling_price'  => 70000,
        'min_price'      => 60000,
        'subtotal'       => 70000,
    ]);

    $laporan = $this->service->getDailyReport($tanggal);

    expect($laporan['total_omset'])->toBe(70000.0)
        ->and($laporan['total_profit'])->toBe(10000.0)
        ->and($laporan['total_transactions'])->toBe(1);
});

test('getDailyReport mengembalikan nol jika tidak ada transaksi', function () {
    $tanggal = '2024-01-15';

    $laporan = $this->service->getDailyReport($tanggal);

    expect($laporan['date'])->toBe($tanggal)
        ->and($laporan['total_omset'])->toBe(0.0)
        ->and($laporan['total_profit'])->toBe(0.0)
        ->and($laporan['total_transactions'])->toBe(0);
});

test('getDailyReport menghitung profit dari multiple items', function () {
    $tanggal = '2024-01-15';

    $produk1 = Product::factory()->create();
    $produk2 = Product::factory()->create();

    $transaksi = Transaction::factory()->create([
        'user_id'          => $this->owner->id,
        'status'           => 'approved',
        'transaction_date' => $tanggal,
        'final_amount'     => 150000,
    ]);

    // Item 1: profit = (80000 - 70000) * 1 = 10000
    TransactionItem::factory()->create([
        'transaction_id' => $transaksi->id,
        'product_id'     => $produk1->id,
        'quantity'       => 1,
        'selling_price'  => 80000,
        'min_price'      => 70000,
        'subtotal'       => 80000,
    ]);

    // Item 2: profit = (70000 - 60000) * 1 = 10000
    TransactionItem::factory()->create([
        'transaction_id' => $transaksi->id,
        'product_id'     => $produk2->id,
        'quantity'       => 1,
        'selling_price'  => 70000,
        'min_price'      => 60000,
        'subtotal'       => 70000,
    ]);

    $laporan = $this->service->getDailyReport($tanggal);

    // Total profit = 10000 + 10000 = 20000
    expect($laporan['total_profit'])->toBe(20000.0);
});

test('endpoint GET /api/analytics/daily-report dapat diakses owner', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $token = $owner->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/analytics/daily-report');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => ['date', 'total_omset', 'total_profit', 'total_transactions'],
        ]);
});

test('endpoint GET /api/analytics/daily-report menolak employee', function () {
    $employee = User::factory()->create(['role' => 'employee']);
    $token = $employee->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/analytics/daily-report');

    $response->assertStatus(403);
});

test('endpoint GET /api/analytics/daily-report menerima query param date', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $token = $owner->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/analytics/daily-report?date=2024-01-15');

    $response->assertStatus(200)
        ->assertJsonPath('data.date', '2024-01-15');
});

test('endpoint GET /api/analytics/daily-report menolak format tanggal tidak valid', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $token = $owner->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/analytics/daily-report?date=invalid-date');

    $response->assertStatus(422);
});
