<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Daftar nama produk material bangunan untuk data realistis.
     */
    private array $namaProduk = [
        'Pipa PVC', 'Semen Portland', 'Cat Tembok', 'Bata Merah',
        'Pasir Bangunan', 'Besi Beton', 'Keramik Lantai', 'Genteng Beton',
        'Kayu Balok', 'Triplek', 'Paku', 'Kawat Beton',
    ];

    /**
     * Daftar satuan produk material bangunan.
     */
    private array $satuan = ['pcs', 'batang', 'sak', 'lembar', 'kg', 'meter', 'roll'];

    /**
     * Daftar ukuran produk.
     */
    private array $ukuran = ['S', 'M', 'L', 'XL', '1/2"', '3/4"', '1"', '2"', '3"', '4"'];

    /**
     * Daftar kode warna untuk membedakan ukuran secara visual.
     */
    private array $kodeWarna = [
        '#3B82F6', // biru
        '#EF4444', // merah
        '#10B981', // hijau
        '#F59E0B', // kuning
        '#8B5CF6', // ungu
        '#EC4899', // pink
        '#06B6D4', // cyan
    ];

    /**
     * Definisi state default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $costPrice = fake()->randomFloat(2, 5000, 500000);
        $minPrice = $costPrice * fake()->randomFloat(2, 1.1, 1.3);
        $sellingPrice = $minPrice * fake()->randomFloat(2, 1.05, 1.5);

        return [
            'name' => fake()->randomElement($this->namaProduk),
            'barcode' => fake()->unique()->ean13(),
            'size' => fake()->randomElement($this->ukuran),
            'color_code' => fake()->randomElement($this->kodeWarna),
            'cost_price' => round($costPrice, 2),
            'min_price' => round($minPrice, 2),
            'selling_price' => round($sellingPrice, 2),
            'stock' => fake()->numberBetween(0, 200),
            'unit' => fake()->randomElement($this->satuan),
            'image_path' => null,
            'stock_min_threshold' => fake()->numberBetween(3, 10),
        ];
    }

    /**
     * State: produk dengan stok kritis (di bawah threshold).
     */
    public function stockKritis(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => fake()->numberBetween(0, 2),
            'stock_min_threshold' => 5,
        ]);
    }
}
