<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => $this->faker->unique()->slug(3),
            'title' => $this->faker->sentence(5),
            'excerpt' => $this->faker->paragraph(2),
            'cover_image' => null,
            'body' => $this->faker->paragraphs(8, true),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'is_published' => true,
        ];
    }
}
