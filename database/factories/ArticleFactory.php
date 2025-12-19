<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title_ar' => $this->faker->sentence,
            'title_en' => $this->faker->sentence,
            'slug' => $this->faker->slug,
            'content_ar' => $this->faker->paragraph,
            'content_en' => $this->faker->paragraph,
            'excerpt_ar' => $this->faker->sentence,
            'excerpt_en' => $this->faker->sentence,
            'type' => 'article',
            // 'author_id' => User::factory(), // Assuming User factory exists
            // 'category_id' => Category::factory(), // Assuming Category factory exists, or we might need to make it nullable or create one
            'is_published' => true,
            'published_at' => now(),
        ];
    }
}
