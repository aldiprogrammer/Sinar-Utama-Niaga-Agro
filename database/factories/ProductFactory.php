<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####??')),
            'category' => fake()->randomElement(['Beras', 'Sayuran', 'Buah', 'Rempah', 'Pakan Ternak']),
            'unit' => fake()->randomElement(['kg', 'liter', 'sak', 'ikat', 'karung']),
            'stock' => fake()->numberBetween(0, 500),
            'price' => fake()->numberBetween(5_000, 500_000),
            'description' => fake()->sentence(),
        ];
    }
}
