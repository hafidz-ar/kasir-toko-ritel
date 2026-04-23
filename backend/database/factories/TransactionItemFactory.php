<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TransactionItem>
 */
class TransactionItemFactory extends Factory
{
    /**
     * Definisi state default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $minPrice     = fake()->randomFloat(2, 10000, 200000);
        $sellingPrice = $minPrice * fake()->randomFloat(2, 1.05, 1.5);
        $quantity     = fake()->numberBetween(1, 10);
        $subtotal     = $sellingPrice * $quantity;

        return [
            'transaction_id' => Transaction::factory(),
            'product_id'     => Product::factory(),
            'quantity'       => $quantity,
            'selling_price'  => round($sellingPrice, 2),
            'min_price'      => round($minPrice, 2),
            'subtotal'       => round($subtotal, 2),
        ];
    }
}
