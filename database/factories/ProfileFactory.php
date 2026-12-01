<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'headline' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'email' => fake()->safeEmail(),
            'image' => null,
            'cv' => null,
            'linkedin_url' => 'https://www.linkedin.com/in/'.fake()->userName(),
            'behance_url' => null,
            'dribbble_url' => null,
            'whatsapp_url' => null,
        ];
    }
}
