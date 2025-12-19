<?php

namespace Database\Factories;

use App\Models\InvestmentRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvestmentRequestFactory extends Factory
{
    protected $model = InvestmentRequest::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'company' => $this->faker->company(),
            'investment_amount' => $this->faker->randomElement(['50000', '100000', '250000', '500000', '1000000']),
            'message' => $this->faker->paragraphs(2, true),
            'is_read' => $this->faker->boolean(30),
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => false,
        ]);
    }
}
