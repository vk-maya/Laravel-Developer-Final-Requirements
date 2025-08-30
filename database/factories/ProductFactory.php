<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(20),
            'price' => $this->faker->randomFloat(2, 10, 9999),
            'image' => 'images/default.png', // default image
            'category' => $this->faker->randomElement(['Electronics', 'Clothing', 'Books', 'Toys']),
            'stock' => $this->faker->numberBetween(0, 500),
        ];
    }
}
