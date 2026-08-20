<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->randomFloat(2, 0.5, 40);

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'sku' => 'EA-'.fake()->unique()->numberBetween(1000, 9999),
            'barcode' => null,
            'description' => fake()->paragraph(),
            'price' => $price,
            'cost' => round($price * 0.55, 2),
            'stock_qty' => fake()->numberBetween(3, 24),
            'min_stock' => 2,
            'weight_gram' => fake()->numberBetween(50, 4000),
            'copper_grade' => fake()->randomElement(['Magan prime', 'Dilmun trade', 'Temple grade']),
            'image_url' => '/images/catalog/temple-lamp.svg',
            'featured' => false,
            'is_active' => true,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock_qty' => 1,
            'min_stock' => 5,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
