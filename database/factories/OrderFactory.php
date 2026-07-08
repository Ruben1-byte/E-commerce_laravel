<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'TV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'total_price' => fake()->numberBetween(50000, 5000000),
            'status' => 'pending',
            'shipping_address' => fake()->address(),
            'tracking_number' => null,
        ];
    }
}