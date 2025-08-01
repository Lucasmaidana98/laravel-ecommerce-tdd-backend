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
        $price = fake()->randomFloat(2, 10, 1000);
        $salePrice = fake()->optional(0.3)->randomFloat(2, 5, $price - 1);
        
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->paragraphs(3, true),
            'short_description' => fake()->sentence(),
            'price' => $price,
            'sale_price' => $salePrice,
            'sku' => fake()->unique()->regexify('[A-Z]{3}[0-9]{6}'),
            'images' => fake()->optional()->randomElements([
                'product1.jpg', 'product2.jpg', 'product3.jpg'
            ], fake()->numberBetween(1, 3)),
            'weight' => fake()->optional()->randomFloat(2, 0.1, 50),
            'dimensions' => fake()->optional()->regexify('[0-9]{2}x[0-9]{2}x[0-9]{2}'),
            'is_active' => fake()->boolean(80),
            'is_featured' => fake()->boolean(20),
            'status' => fake()->randomElement(['active', 'inactive', 'out_of_stock']),
        ];
    }
}
