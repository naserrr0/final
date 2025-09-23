<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_code' => 'ORD-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(10)),
            'user_id' => User::factory(),
            'total_amount' => $this->faker->randomFloat(2, 50, 2000),
            'status' => $this->faker->randomElement(['PENDING', 'PAID', 'CANCELLED', 'COMPLETED']),
            'shipping_address' => [
                'city' => $this->faker->city(),
                'street' => $this->faker->streetAddress(),
                'postal_code' => $this->faker->postcode(),
            ],
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}