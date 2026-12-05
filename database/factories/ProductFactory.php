<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
            "name" => fake()->name(),
            "price" => fake()->randomFloat(min: 10, max: 100),
            "sale_price" => fake()->optional(0.7)->randomFloat(min: 10, max: 100),
            "description" => fake()->paragraph(),
            "image_path" => fake()->optional()->imageUrl(),
            "user_id" => User::inRandomOrder()->first()->id,
        ];
    }
}
