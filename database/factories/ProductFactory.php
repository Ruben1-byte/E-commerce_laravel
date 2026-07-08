<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(3, true));

        return [
            'brand_id' => Brand::factory(),
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'price' => fake()->numberBetween(50000, 5000000),
            'stock' => fake()->numberBetween(0, 100),
            'description' => fake()->sentence(),
            'specifications' => ['Garansi Resmi' => 'Ya'],
            'image' => null,
            'warranty_months' => fake()->numberBetween(0, 36),
        ];
    }
}