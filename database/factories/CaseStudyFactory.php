<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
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
            'title' => $this->faker->sentence(4),
            'subtitle' => $this->faker->sentence(8),
            'excerpt' => $this->faker->paragraph(2),
            'cover_image' => null,
            'body' => $this->faker->paragraphs(6, true),
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
