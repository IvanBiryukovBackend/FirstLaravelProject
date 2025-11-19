<?php

namespace Database\Factories;

use App\Models\Category;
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
            "name" => fake()->word(),
            "price" => fake()->randomFloat(0, 5000, 15000),
            "description" => fake()->paragraph(),
            "count" => fake()->numberBetween(0, 100),
            "category_id"=> Category::inRandomOrder()->first()->id
        ];
    }
}
