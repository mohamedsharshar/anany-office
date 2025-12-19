<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        $categories = ['audit', 'tax', 'corporate', 'financial', 'governance', 'laws', 'iso'];
        
        return [
            'question_ar' => $this->faker->sentence() . '؟',
            'question_en' => $this->faker->sentence() . '?',
            'answer_ar' => $this->faker->paragraph(),
            'answer_en' => $this->faker->paragraph(),
            'category_id' => $this->faker->randomElement($categories),
            'order' => $this->faker->numberBetween(1, 100),
            'is_active' => $this->faker->boolean(80),
            'views_count' => $this->faker->numberBetween(0, 1000),
            'helpful_count' => $this->faker->numberBetween(0, 100),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
