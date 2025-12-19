<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Industry>
 */
class IndustryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_ar' => $this->faker->word,
            'name_en' => $this->faker->word,
            'slug' => $this->faker->slug,
            'description_ar' => $this->faker->paragraph,
            'description_en' => $this->faker->paragraph,
            'is_active' => true,
            'order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
