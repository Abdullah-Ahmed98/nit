<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use App\Models\CaseStudyImageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseStudyImageSection>
 */
class CaseStudyImageSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_study_id' => CaseStudy::factory(),
            'position' => 'full',
            'heading' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'sort_order' => 0,
        ];
    }
}