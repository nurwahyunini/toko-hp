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
    private static array $brands = ['Samsung', 'Apple', 'Xiaomi', 'OPPO', 'Vivo', 'Realme', 'OnePlus', 'Nokia', 'Sony', 'Motorola'];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(3, true);
        $price = fake()->randomFloat(2, 500000, 15000000);

        return [
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'brand' => fake()->randomElement(self::$brands),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'discount_price' => fake()->boolean(30) ? $price * 0.9 : null,
            'stock' => fake()->numberBetween(0, 100),
            'sku' => strtoupper(Str::random(8)),
            'thumbnail' => null,
            'condition' => fake()->randomElement(['new', 'used', 'refurbished']),
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
            'specifications' => null,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }
}
