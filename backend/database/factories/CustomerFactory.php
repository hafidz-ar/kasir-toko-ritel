<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Definisi state default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'is_special' => false,
        ];
    }

    /**
     * State: pelanggan spesial dengan histori harga khusus.
     */
    public function spesial(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_special' => true,
        ]);
    }
}
