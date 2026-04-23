<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data awal.
     */
    public function run(): void
    {
        // Buat user Owner: Ci Ali
        User::create([
            'name' => 'Ci Ali',
            'email' => 'owner@toko.com',
            'password' => 'password',
            'role' => 'owner',
            'telegram_chat_id' => null,
        ]);

        // Buat user Karyawan
        User::create([
            'name' => 'Karyawan',
            'email' => 'employee@toko.com',
            'password' => 'password',
            'role' => 'employee',
            'telegram_chat_id' => null,
        ]);

        // Buat 5 produk contoh yang realistis untuk toko material
        $produkContoh = [
            [
                'name' => 'Pipa PVC',
                'barcode' => '8991234567890',
                'size' => '1/2"',
                'color_code' => '#3B82F6',
                'cost_price' => 15000.00,
                'min_price' => 18000.00,
                'selling_price' => 22000.00,
                'stock' => 150,
                'unit' => 'batang',
                'stock_min_threshold' => 10,
            ],
            [
                'name' => 'Semen Portland',
                'barcode' => '8991234567891',
                'size' => '50kg',
                'color_code' => '#6B7280',
                'cost_price' => 55000.00,
                'min_price' => 62000.00,
                'selling_price' => 70000.00,
                'stock' => 80,
                'unit' => 'sak',
                'stock_min_threshold' => 15,
            ],
            [
                'name' => 'Cat Tembok',
                'barcode' => '8991234567892',
                'size' => '5kg',
                'color_code' => '#FBBF24',
                'cost_price' => 85000.00,
                'min_price' => 95000.00,
                'selling_price' => 110000.00,
                'stock' => 45,
                'unit' => 'kaleng',
                'stock_min_threshold' => 5,
            ],
            [
                'name' => 'Bata Merah',
                'barcode' => '8991234567893',
                'size' => 'Standar',
                'color_code' => '#EF4444',
                'cost_price' => 700.00,
                'min_price' => 850.00,
                'selling_price' => 1000.00,
                'stock' => 2000,
                'unit' => 'pcs',
                'stock_min_threshold' => 200,
            ],
            [
                'name' => 'Pasir Bangunan',
                'barcode' => '8991234567894',
                'size' => 'Halus',
                'color_code' => '#D97706',
                'cost_price' => 180000.00,
                'min_price' => 210000.00,
                'selling_price' => 250000.00,
                'stock' => 30,
                'unit' => 'kubik',
                'stock_min_threshold' => 5,
            ],
        ];

        foreach ($produkContoh as $produk) {
            Product::create($produk);
        }

        // Buat 3 pelanggan contoh
        $pelangganContoh = [
            [
                'name' => 'Pak Budi Santoso',
                'phone' => '081234567890',
                'is_special' => true,
            ],
            [
                'name' => 'Ibu Sari Dewi',
                'phone' => '082345678901',
                'is_special' => false,
            ],
            [
                'name' => 'Pak Hendra Wijaya',
                'phone' => '083456789012',
                'is_special' => true,
            ],
        ];

        foreach ($pelangganContoh as $pelanggan) {
            Customer::create($pelanggan);
        }
    }
}
