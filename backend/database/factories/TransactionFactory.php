<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Definisi state default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAmount    = fake()->randomFloat(2, 10000, 1000000);
        $discountAmount = 0;
        $finalAmount    = $totalAmount - $discountAmount;

        return [
            'user_id'          => User::factory(),
            'customer_id'      => null,
            'status'           => fake()->randomElement(['pending', 'approved']),
            'total_amount'     => $totalAmount,
            'discount_amount'  => $discountAmount,
            'final_amount'     => $finalAmount,
            'notes'            => null,
            'transaction_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
        ];
    }

    /**
     * State: transaksi dengan status approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    /**
     * State: transaksi dengan status pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
